/** Helpers shared by the desktop (web.js) and mobile (mobile.js) pages. */

export const EASE = 'cubic-bezier(.2,.7,.2,1)';

export const prefersReducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

export const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));

export const pad = (number) => String(number).padStart(2, '0');

export const countLabel = (count) => count + (count === 1 ? ' serviço' : ' serviços');

/** Height of the main navbar, sticky at the top of the page above the mounted root. */
export const navbarHeight = () => document.querySelector('.site-navbar')?.offsetHeight ?? 0;

export function scrollToTopInstantly() {
    try {
        window.scrollTo({ top: 0, behavior: 'instant' });
    } catch {
        window.scrollTo(0, 0);
    }
}

/** Wraps the callback so it runs at most once per animation frame. */
export function oncePerFrame(callback) {
    let scheduled = false;

    return () => {
        if (scheduled) {
            return;
        }

        scheduled = true;
        requestAnimationFrame(() => {
            scheduled = false;
            callback();
        });
    };
}

/**
 * Sets data-x-in on the elements matching the selectors once they enter the viewport, which starts their
 * reveal transition in the CSS. Returns the function that picks up new elements, to call after every render.
 */
export function createRevealer(selectors) {
    const pending = selectors.map((selector) => `${selector}:not([data-x-in])`).join(',');
    const observer =
        'IntersectionObserver' in window
            ? new IntersectionObserver(
                  (entries) =>
                      entries.forEach((entry) => {
                          if (entry.isIntersecting) {
                              entry.target.setAttribute('data-x-in', '');
                              observer.unobserve(entry.target);
                          }
                      }),
                  { rootMargin: '0px 0px -2% 0px', threshold: 0.02 },
              )
            : null;

    return () => {
        const elements = document.querySelectorAll(pending);

        if (!observer || prefersReducedMotion) {
            elements.forEach((element) => element.setAttribute('data-x-in', ''));

            return;
        }

        elements.forEach((element) => observer.observe(element));
    };
}

/** The catalog the server embeds in the page, with the lookups both pages need. */
export function createCatalog({ areas, services, steps, faq }) {
    const areaOf = (service) => areas.find((area) => area.id === service.areaId);
    const servicesIn = (area) => services.filter((service) => service.areaId === area.id);

    return {
        areas,
        services,
        steps,
        faq,
        areaOf,
        servicesIn,
        areaIndexOf: (service) => Math.max(0, areas.indexOf(areaOf(service))),
        positionInArea: (service) =>
            Math.max(0, services.filter((item) => item.areaId === service.areaId).indexOf(service)),
    };
}

/** Card of an area in the hero (marquee on desktop, carousel on mobile). */
export function areaCard(area, catalog, open) {
    return {
        number: 'Área ' + area.number,
        label: countLabel(catalog.servicesIn(area).length),
        title: area.shortName,
        summary: area.summary,
        color: area.color,
        cta: 'Ver serviços',
        ariaLabel: 'Ver serviços de ' + area.name,
        open,
    };
}

/** Services listed below the open one: the rest of its area first, then the other areas. */
export function relatedServices(items, openIndex, catalog) {
    const open = catalog.services[openIndex];
    const others = items.filter((_, index) => index !== openIndex);
    const sameArea = others.filter((item) => item.areaId === open.areaId);

    return {
        items: [...sameArea, ...others.filter((item) => item.areaId !== open.areaId)],
        title: sameArea.length ? 'Mais em ' + catalog.areaOf(open).shortName : 'Outros serviços',
    };
}

/** Adds the reveal delay of each item, so a list comes in one item after the other. */
export const withDelays = (items, delayStep) =>
    items.map((item, index) => ({ ...item, delay: index * delayStep + 'ms' }));

/** What the open service includes, numbered. */
export const includedItems = (service, delayStep) =>
    withDelays(service.included, delayStep).map((item, index) => ({ ...item, number: pad(index + 1) }));
