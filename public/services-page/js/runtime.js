/**
 * Minimal renderer for the page templates (the <template> elements written in Blade).
 *
 * Template syntax:
 * - {{ path }} in text and attributes: a value of the view model, looked up by dot path.
 *   When a binding is the whole attribute value, null, undefined and false remove the attribute
 *   (aria-* attributes keep "false").
 * - on<event>="{{ path }}": an event listener (onClick, onKeyDown, onScroll...).
 * - <sc-if value="{{ path }}">: renders its children when the value is truthy.
 * - <sc-for list="{{ path }}" as="name">: renders its children once per item of the list.
 *
 * Every render builds the tree again and morphs it into the mounted root, so the existing nodes,
 * the open state of <details> and the data-x-* attributes set by the page scripts survive it.
 */

const BINDING = /\{\{\s*([^}]+?)\s*\}\}/g;
const WHOLE_BINDING = /^\s*\{\{\s*([^}]+?)\s*\}\}\s*$/;

/** Event handlers of each element, by event type. A type keeps its listener once attached; its handler may be null. */
const handlersByElement = new WeakMap();

function resolve(path, scope) {
    let value = scope;

    for (const key of path.split('.')) {
        if (value == null) {
            return undefined;
        }

        value = value[key];
    }

    return value;
}

function resolveWhole(binding, scope) {
    const match = binding?.match(WHOLE_BINDING);

    return match ? resolve(match[1], scope) : undefined;
}

function interpolate(text, scope) {
    return text.replace(BINDING, (_, path) => {
        const value = resolve(path, scope);

        return value == null ? '' : String(value);
    });
}

function listen(element, type, handler) {
    let handlers = handlersByElement.get(element);

    if (!handlers) {
        handlers = new Map();
        handlersByElement.set(element, handlers);
    }

    if (!handlers.has(type)) {
        element.addEventListener(type, (event) => handlers.get(type)?.(event));
    }

    handlers.set(type, handler);
}

function bindAttributes(element, scope) {
    for (const { name, value } of [...element.attributes]) {
        if (name.startsWith('on')) {
            element.removeAttribute(name);
            const handler = resolveWhole(value, scope);

            if (typeof handler === 'function') {
                listen(element, name.slice(2), handler);
            }

            continue;
        }

        if (WHOLE_BINDING.test(value)) {
            const resolved = resolveWhole(value, scope);
            const omitted = resolved == null || (resolved === false && !name.startsWith('aria-'));

            if (omitted) {
                element.removeAttribute(name);
            } else {
                element.setAttribute(name, String(resolved));
            }
        } else if (value.includes('{{')) {
            element.setAttribute(name, interpolate(value, scope));
        }
    }
}

function renderNodes(nodes, scope, output) {
    for (const node of nodes) {
        if (node.nodeType === Node.TEXT_NODE) {
            output.push(document.createTextNode(interpolate(node.nodeValue, scope)));

            continue;
        }

        if (node.nodeType !== Node.ELEMENT_NODE) {
            continue;
        }

        if (node.localName === 'sc-for') {
            const name = node.getAttribute('as');

            for (const item of resolveWhole(node.getAttribute('list'), scope) ?? []) {
                const itemScope = Object.create(scope);
                itemScope[name] = item;
                renderNodes(node.childNodes, itemScope, output);
            }

            continue;
        }

        if (node.localName === 'sc-if') {
            if (resolveWhole(node.getAttribute('value'), scope)) {
                renderNodes(node.childNodes, scope, output);
            }

            continue;
        }

        const element = node.cloneNode(false);
        bindAttributes(element, scope);

        const children = [];
        renderNodes(node.childNodes, scope, children);
        element.append(...children);
        output.push(element);
    }
}

const isPreserved = (attribute) => attribute === 'open' || attribute.startsWith('data-x-');

/** Turns the children of `current` into those of `next`, reusing the nodes that match by position. */
function morph(current, next) {
    const nextChildren = [...next.childNodes];
    const currentChildren = [...current.childNodes];

    nextChildren.forEach((nextChild, index) => {
        const currentChild = currentChildren[index];

        if (!currentChild) {
            current.appendChild(nextChild);

            return;
        }

        const sameKind =
            currentChild.nodeType === nextChild.nodeType &&
            (currentChild.nodeType !== Node.ELEMENT_NODE || currentChild.localName === nextChild.localName);

        if (!sameKind) {
            current.replaceChild(nextChild, currentChild);

            return;
        }

        if (currentChild.nodeType === Node.TEXT_NODE) {
            if (currentChild.nodeValue !== nextChild.nodeValue) {
                currentChild.nodeValue = nextChild.nodeValue;
            }

            return;
        }

        if (currentChild.nodeType !== Node.ELEMENT_NODE) {
            return;
        }

        for (const { name } of [...currentChild.attributes]) {
            if (!isPreserved(name) && !nextChild.hasAttribute(name)) {
                currentChild.removeAttribute(name);
            }
        }

        for (const { name, value } of [...nextChild.attributes]) {
            if (currentChild.getAttribute(name) !== value) {
                currentChild.setAttribute(name, value);
            }
        }

        const currentHandlers = handlersByElement.get(currentChild);
        currentHandlers?.forEach((_, type) => currentHandlers.set(type, null));
        handlersByElement.get(nextChild)?.forEach((handler, type) => listen(currentChild, type, handler));

        morph(currentChild, nextChild);
    });

    while (current.childNodes.length > nextChildren.length) {
        current.removeChild(current.lastChild);
    }
}

/**
 * Base class of the pages. Subclasses implement viewModel(), the values the template binds to,
 * and may implement mounted() and updated(previousState).
 */
export class Component {
    #template = null;
    #root = null;
    #rendering = false;

    constructor(props) {
        this.props = props;
        this.state = {};
    }

    setState(changes) {
        const previousState = this.state;
        this.state = { ...previousState, ...changes };
        this.#render();
        this.updated?.(previousState);
    }

    mount(template, root) {
        this.#template = template;
        this.#root = root;
        this.#render();
        this.mounted?.();
    }

    #render() {
        if (this.#rendering) {
            return;
        }

        this.#rendering = true;

        try {
            const output = [];
            renderNodes(this.#template.content.childNodes, this.viewModel(), output);

            const next = document.createElement('div');
            next.append(...output);
            morph(this.#root, next);
        } finally {
            this.#rendering = false;
        }
    }
}
