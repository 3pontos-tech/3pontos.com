/** Desktop page (wider than 980px): renders templates/web.blade.php. */
import { Component } from './runtime.js';
import {
    EASE,
    areaCard,
    clamp,
    countLabel,
    createRevealer,
    includedItems,
    oncePerFrame,
    pad,
    prefersReducedMotion,
    relatedServices,
    scrollToTopInstantly,
    withDelays,
} from './shared.js';

const REVEALED = ['.rv', '.cnt', '.rz', '.fbg', '.stg', '.pvz', '.bl', '.kl', '.lnd'];

const ROW_COLORS = { on: '#fdfdfd', off: 'rgba(253,253,253,0.14)', dim: '#a9a9aa', inverse: '#09090a' };

/** Height of the header once it shrinks on scroll. */
const COMPACT_HEADER_HEIGHT = 72;

function animateIn(selector, { y = 16, duration = 550, stagger = 60 } = {}) {
    if (prefersReducedMotion) {
        return;
    }

    document.querySelectorAll(selector).forEach((element, index) =>
        element.animate(
            [
                { opacity: 0, transform: `translateY(${y}px)` },
                { opacity: 1, transform: 'none' },
            ],
            {
                duration,
                delay: index * stagger,
                easing: EASE,
                fill: 'backwards',
            },
        ),
    );
}

export class WebPage extends Component {
    constructor(props) {
        super(props);

        const route = props.router.current();

        this.state = {
            view: route.view,
            serviceIndex: route.serviceIndex,
            // the hero marquee stops while a service is open
            paused: route.view === 'detail',
            step: 0,
            areaIndex: 0,
            previewIndex: 0,
            returnToCatalog: false,
        };
    }

    /**
     * Sections pinned below the header while they fit the viewport: scrolling through one moves through its tabs
     * (the steps, then the areas). `suffix` names its CSS custom properties (--ph, --ph2...).
     */
    get pinnedSections() {
        const { steps, areas } = this.props.catalog;

        return [
            { id: 'como', stateKey: 'step', count: steps.length, suffix: '' },
            { id: 'servicos', stateKey: 'areaIndex', count: areas.length, suffix: '2' },
        ];
    }

    mounted() {
        const root = document.documentElement;

        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        this.restoringHistory = false;
        addEventListener('popstate', () => this.restoreFromHistory());

        this.reveal = createRevealer(REVEALED);
        this.reveal();

        this.layoutPinnedSections();
        document.fonts?.ready.then(() => this.layoutPinnedSections());
        setTimeout(() => this.layoutPinnedSections(), 600);
        addEventListener('resize', () => this.layoutPinnedSections());

        const onScroll = oncePerFrame(() => {
            const y = window.scrollY;
            const max = root.scrollHeight - innerHeight;

            root.style.setProperty('--sp', max > 0 ? (y / max).toFixed(4) : 0);
            root.style.setProperty('--hy', Math.min(y, 1400).toFixed(0));
            this.syncPinnedSections();
            root.toggleAttribute('data-x-sc', y > 12);
            root.toggleAttribute('data-x-far', y > 900);
        });
        addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // the hero spotlight follows the pointer
        addEventListener(
            'pointermove',
            (event) => {
                const hero = document.getElementById('hero');

                if (!hero) {
                    return;
                }

                const rect = hero.getBoundingClientRect();

                if (event.clientY > rect.bottom) {
                    return;
                }

                root.style.setProperty('--mx', event.clientX - rect.left + 'px');
                root.style.setProperty('--my', event.clientY - rect.top + 'px');
            },
            { passive: true },
        );
    }

    /** Browser back/forward between the list and a service. */
    restoreFromHistory() {
        const { catalog, router } = this.props;
        const route = router.current();
        const changes = { view: route.view, serviceIndex: route.serviceIndex, paused: route.view === 'detail' };

        if (route.view === 'home' && this.state.view === 'detail') {
            const service = catalog.services[this.state.serviceIndex];

            changes.areaIndex = catalog.areaIndexOf(service);
            changes.previewIndex = catalog.positionInArea(service);
            changes.returnToCatalog = true;
        }

        this.restoringHistory = true;
        this.setState(changes);
        this.restoringHistory = false;
        document.title = router.title(route.view, catalog.services[route.serviceIndex]);

        if (route.view === 'detail') {
            scrollToTopInstantly();
        }
    }

    layoutPinnedSections() {
        this.pinnedSections.forEach((section) => this.layoutPinnedSection(section));
    }

    /**
     * The tabs and the panel pin right below the header, always at full scale. The height is computed once for the
     * tallest content and stays fixed, so switching tabs never changes the page height. When the section does not
     * fit the viewport (or the viewport is 980px wide or narrower) it stays in the flow and the tabs work on click.
     */
    layoutPinnedSection({ id, count, suffix }) {
        const section = document.getElementById(id);
        const box = section?.querySelector('.pinbox');
        const pin = box?.querySelector('.pin-in');
        const header = document.querySelector('.hd');

        if (!pin) {
            return;
        }

        const wrapper = pin.firstElementChild;
        const tablistRect = wrapper.querySelector('[role=tablist]').getBoundingClientRect();
        const panel = wrapper.querySelector('[role=tabpanel]');
        const panelRect = panel.getBoundingClientRect();
        const { full, lean } =
            id === 'servicos'
                ? this.measureCatalog(panel, panelRect.top - tablistRect.top)
                : this.measureSteps(panelRect.bottom - tablistRect.top);

        // the header shrinks on scroll: while the section is pinned it is already compact
        const margin = innerHeight < 820 ? 16 : 28;
        const top = Math.min(header ? header.offsetHeight : COMPACT_HEADER_HEIGHT, COMPACT_HEADER_HEIGHT) + margin;
        const available = innerHeight - top - margin;
        const pinned = innerWidth > 980 && lean <= available;
        const tight = pinned && full > available;
        const height = Math.ceil(tight ? lean : full);
        const rootStyle = document.documentElement.style;

        section.toggleAttribute('data-nopin', !pinned);
        section.toggleAttribute('data-tight', tight);
        rootStyle.setProperty('--ph' + suffix, height + 'px');
        rootStyle.setProperty('--pm' + suffix, height + 'px');
        rootStyle.setProperty('--pt' + suffix, Math.round(top) + 'px');

        // one scroll snap point per tab while pinned
        const snaps = box.querySelector('.snaps');

        if (snaps && pinned) {
            const range = box.offsetHeight - pin.offsetHeight;

            if (snaps.children.length !== count) {
                snaps.innerHTML = '<i></i>'.repeat(count);
            }

            [...snaps.children].forEach((point, index) => {
                point.style.top = Math.round((range * (index + 0.5)) / count) + 'px';
            });
        }
    }

    /** The tallest step panel seen at the current viewport size. */
    measureSteps(height) {
        const viewport = innerWidth + 'x' + innerHeight;

        if (this.stepsViewport !== viewport) {
            this.stepsViewport = viewport;
            this.stepsHeight = 0;
        }

        this.stepsHeight = Math.max(this.stepsHeight, height);

        return { full: this.stepsHeight, lean: this.stepsHeight };
    }

    /**
     * Catalog height for the area with the most services and the longest intro (full), and without the intro (lean),
     * which the CSS drops when the full height does not fit.
     */
    measureCatalog(panel, tabsHeight) {
        const { catalog } = this.props;
        const column = panel.firstElementChild;
        const lead = column.querySelector('p.lead');
        const preview = panel.querySelector('.pv');
        const rows = panel.querySelectorAll('.row');
        const mostServices = Math.max(...catalog.areas.map((area) => catalog.servicesIn(area).length));
        const rowHeight = rows.length ? rows[0].getBoundingClientRect().height : 100;
        const columnGap = parseFloat(getComputedStyle(column).rowGap) || 0;

        // measures the longest intro with an invisible copy of the paragraph
        const probe = lead.cloneNode(false);
        probe.className = 'lead';
        probe.setAttribute('aria-hidden', 'true');
        probe.style.cssText = lead.style.cssText;
        probe.style.setProperty('position', 'absolute');
        probe.style.setProperty('visibility', 'hidden');
        probe.style.setProperty('display', 'block', 'important');
        probe.style.setProperty('width', Math.min(column.clientWidth, 560) + 'px');
        column.appendChild(probe);

        let introHeight = 0;

        for (const area of catalog.areas) {
            probe.textContent = area.intro;
            introHeight = Math.max(introHeight, probe.offsetHeight);
        }

        probe.remove();

        const listHeight = mostServices * rowHeight;
        const previewHeight = preview ? preview.offsetHeight : 0;

        return {
            full: tabsHeight + Math.max(introHeight + columnGap + listHeight, previewHeight),
            lean: tabsHeight + Math.max(listHeight, previewHeight),
        };
    }

    /** Scroll range of a pinned section, or null when it is not pinned. */
    pinRange(id) {
        const box = document.querySelector(`#${id} .pinbox`);
        const pin = box?.querySelector('.pin-in');

        if (!pin || getComputedStyle(pin).position !== 'sticky') {
            return null;
        }

        const offset = parseFloat(getComputedStyle(pin).top) || 0;

        return {
            top: box.getBoundingClientRect().top + window.scrollY - offset,
            offset,
            length: box.offsetHeight - pin.offsetHeight,
        };
    }

    /** Picks the tab of each pinned section from the scroll position and fills its progress bars. */
    syncPinnedSections() {
        if (this.state.view !== 'home') {
            return;
        }

        const rootStyle = document.documentElement.style;

        this.pinnedSections.forEach(({ id, stateKey, count, suffix }) => {
            const range = this.pinRange(id);

            if (!range || range.length <= 0) {
                return;
            }

            const progress = clamp((window.scrollY - range.top) / range.length);
            const position = progress * count;
            const index = Math.min(count - 1, Math.floor(position));

            rootStyle.setProperty('--tp' + suffix, (progress >= 1 ? 1 : position - index).toFixed(3));
            rootStyle.setProperty('--cp' + suffix, progress.toFixed(3));

            if (index !== this.state[stateKey]) {
                this.setState(stateKey === 'areaIndex' ? { areaIndex: index, previewIndex: 0 } : { [stateKey]: index });
            }
        });
    }

    /** Opens a tab: scrolls to its slice of the pinned section, or just selects it when the section is not pinned. */
    goToTab(id, index, instant = false) {
        const { stateKey, count } = this.pinnedSections.find((section) => section.id === id);
        const range = this.pinRange(id);

        if (!range) {
            this.setState({ [stateKey]: index });

            return;
        }

        window.scrollTo({
            top: range.top + range.offset + (range.length * (index + 0.5)) / count,
            behavior: instant || prefersReducedMotion ? 'instant' : 'smooth',
        });
    }

    updated(previous) {
        const state = this.state;
        const sameView = state.view === previous.view;

        if (!this.restoringHistory && (!sameView || previous.serviceIndex !== state.serviceIndex)) {
            this.props.router.push(state.view, this.props.catalog.services[state.serviceIndex]);
        }

        requestAnimationFrame(() => this.reveal());

        if (
            state.view === 'home' &&
            (!sameView || previous.step !== state.step || previous.areaIndex !== state.areaIndex)
        ) {
            requestAnimationFrame(() => this.layoutPinnedSections());
        }

        if (state.view === 'home' && previous.view === 'detail' && state.returnToCatalog) {
            this.state.returnToCatalog = false;
            requestAnimationFrame(() => {
                this.layoutPinnedSections();
                this.goToTab('servicos', state.areaIndex, true);
            });
        }

        if (sameView && state.step !== previous.step) {
            animateIn('.stp > div', { y: 12, stagger: 90 });
        }

        if (sameView && state.areaIndex !== previous.areaIndex) {
            animateIn('#servicos .pnl');
            animateIn('#servicos .pvc', { y: 10, duration: 500 });
        } else if (sameView && state.previewIndex !== previous.previewIndex) {
            animateIn('#servicos .pvc', { y: 8, duration: 420 });
        }
    }

    viewModel() {
        const { catalog } = this.props;
        const { areas, services, steps } = catalog;
        const state = this.state;

        const openService = (serviceIndex) => {
            this.setState({ view: 'detail', serviceIndex, paused: true });
            scrollToTopInstantly();
        };
        const selectArea = (index) => this.goToTab('servicos', index);
        const selectStep = (index) => this.goToTab('como', index);

        // the left and right arrows move between the tabs, and the focus with them
        const arrowKeys = (count, current, select, tabSelector) => (event) => {
            const direction = { ArrowRight: 1, ArrowLeft: -1 }[event.key];

            if (!direction) {
                return;
            }

            event.preventDefault();
            const index = (current + direction + count) % count;
            select(index);
            requestAnimationFrame(() => document.querySelectorAll(tabSelector)[index]?.focus());
        };

        // a tab's top bar fills as the section scrolls: full before the current tab, `progress` on it
        const tabFill = (index, current, progress) => (index < current ? 1 : index === current ? progress : 0);

        const serviceItems = services.map((service, index) => ({
            ...service,
            label: catalog.areaOf(service).shortName,
            open: () => openService(index),
        }));

        // hero marquee: the area cards twice in a row; the copy is hidden from assistive technology
        const cards = areas.map((area, index) => areaCard(area, catalog, () => selectArea(index)));
        const marquee = [...cards, ...cards].map((card, index) => ({
            ...card,
            ariaHidden: index >= areas.length ? 'true' : undefined,
            tabIndex: index >= areas.length ? -1 : 0,
        }));

        const stepTabs = steps.map((step, index) => ({
            ...step,
            meta: step.duration ? step.number + ' · ' + step.duration : step.number,
            selected: index === state.step,
            tabIndex: index === state.step ? 0 : -1,
            select: () => selectStep(index),
            arrowKeys: arrowKeys(steps.length, state.step, selectStep, '.g4 .tb'),
            opacity: index === state.step ? 1 : 0.6,
            fill: tabFill(index, state.step, 'var(--tp, 0)'),
        }));

        const currentArea = areas[state.areaIndex];
        const areaTabs = areas.map((area, index) => ({
            ...area,
            countLabel: countLabel(catalog.servicesIn(area).length),
            selected: index === state.areaIndex,
            tabIndex: index === state.areaIndex ? 0 : -1,
            select: () => selectArea(index),
            arrowKeys: arrowKeys(areas.length, state.areaIndex, selectArea, '#servicos [role=tab]'),
            opacity: index === state.areaIndex ? 1 : 0.64,
            fill: tabFill(index, state.areaIndex, 'var(--tp2, 0)'),
        }));

        // the services of the current area; hovering or focusing one shows it in the preview
        const inArea = serviceItems.filter((service) => service.areaId === currentArea.id);
        const previewIndex = Math.min(state.previewIndex, inArea.length - 1);
        const rows = inArea.map((service, index) => {
            const previewed = index === previewIndex;

            return {
                ...service,
                index,
                position: pad(index + 1),
                preview: () => {
                    if (this.state.previewIndex !== index) {
                        this.setState({ previewIndex: index });
                    }
                },
                textColor: previewed ? ROW_COLORS.on : ROW_COLORS.dim,
                glowOpacity: previewed ? 1 : 0.55,
                arrowBorder: previewed ? ROW_COLORS.on : ROW_COLORS.off,
                arrowBackground: previewed ? ROW_COLORS.on : 'transparent',
                arrowColor: previewed ? ROW_COLORS.inverse : ROW_COLORS.on,
            };
        });
        const previewed = inArea[previewIndex];

        const service = services[state.serviceIndex];
        const serviceArea = catalog.areaOf(service);
        const related = relatedServices(serviceItems, state.serviceIndex, catalog);

        return {
            isHome: state.view === 'home',
            isDetail: state.view === 'detail',
            goHome: () => {
                this.setState({ view: 'home', paused: false });
                scrollToTopInstantly();
            },

            marquee,
            marqueeClass: state.paused ? 'pz' : '',

            stepTabs,
            currentStep: steps[state.step],
            previousStep: () => selectStep(Math.max(0, state.step - 1)),
            nextStep: () => {
                if (state.step < steps.length - 1) {
                    selectStep(state.step + 1);
                } else {
                    document
                        .getElementById('servicos')
                        ?.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth' });
                }
            },

            areaCount: areas.length,
            serviceCountLabel: countLabel(services.length),
            areaTabs,
            currentArea,
            rows,
            preview: {
                ...previewed,
                tags: previewed.included.slice(0, 3),
                position: pad(previewIndex + 1),
                total: pad(inArea.length),
            },

            service,
            serviceArea,
            included: includedItems(service, 90),
            relatedServices: related.items,
            relatedTitle: related.title,
            backToArea: () =>
                this.setState({
                    view: 'home',
                    paused: false,
                    areaIndex: areas.indexOf(serviceArea),
                    previewIndex: catalog.positionInArea(service),
                    returnToCatalog: true,
                }),

            faq: withDelays(catalog.faq, 70),
            scrollToTop: () => window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' }),
        };
    }
}
