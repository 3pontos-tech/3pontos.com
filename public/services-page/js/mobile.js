/** Mobile page (980px wide or narrower): renders templates/mobile.blade.php. */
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
    withDelays,
} from './shared.js';

const REVEALED = ['.rv', '.rz', '.fbg', '.stg', '.bl', '.kl'];

/** Height of the sticky header. */
const HEADER_HEIGHT = 61;

/** Distance between two cards of the hero carousel: card width plus gap. */
const CAROUSEL_STRIDE = 284;

const topOf = (element) => element.getBoundingClientRect().top;

function scrollToY(y, smooth) {
    window.scrollTo({ top: Math.max(0, y), behavior: smooth && !prefersReducedMotion ? 'smooth' : 'auto' });
}

export class MobilePage extends Component {
    constructor(props) {
        super(props);

        const route = props.router.current();

        this.state = {
            view: route.view,
            serviceIndex: route.serviceIndex,
            areaIndex: 0,
            carouselIndex: 0,
            menuOpen: false,
            // set when going back to the list: the area and the service to bring into view
            returnTo: null,
        };
    }

    mounted() {
        this.reveal = createRevealer(REVEALED);
        this.reveal();
        this.sync();

        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        addEventListener(
            'scroll',
            oncePerFrame(() => this.sync()),
            { passive: true },
        );

        this.restoringHistory = false;
        addEventListener('popstate', () => this.restoreFromHistory());
    }

    /** Browser back/forward between the list and a service. */
    restoreFromHistory() {
        const { catalog, router } = this.props;
        const route = router.current();
        const changes = { view: route.view, serviceIndex: route.serviceIndex, menuOpen: false };

        if (route.view === 'home' && this.state.view === 'detail') {
            changes.areaIndex = catalog.areaIndexOf(catalog.services[this.state.serviceIndex]);
            changes.returnTo = { areaIndex: changes.areaIndex, serviceIndex: this.state.serviceIndex };
        }

        this.restoringHistory = true;
        this.setState(changes);
        this.restoringHistory = false;
        document.title = router.title(route.view, catalog.services[route.serviceIndex]);
    }

    scrollToSection(id, smooth) {
        const section = document.getElementById(id);

        if (section) {
            scrollToY(topOf(section) + window.scrollY - HEADER_HEIGHT, smooth);
        }
    }

    scrollChipIntoView(index, smooth) {
        const row = document.querySelector('#chips .sn');
        const chip = row?.children[index];

        chip &&
            row.scrollTo({ left: chip.offsetLeft - 24, behavior: smooth && !prefersReducedMotion ? 'smooth' : 'auto' });
    }

    /**
     * The chips filter the list to one area. Showing an area scrolls back to the start of the list, right below
     * the chips; with onlyIfPast it scrolls only when the reader is already further down.
     */
    showArea(index, { smooth = false, onlyIfPast = false } = {}) {
        if (this.state.areaIndex !== index) {
            this.setState({ areaIndex: index });
        }

        const chips = document.getElementById('chips');

        if (!chips) {
            return;
        }

        const listTop =
            topOf(chips.parentElement.querySelector('#svl')) + window.scrollY - HEADER_HEIGHT - chips.offsetHeight;

        if (onlyIfPast && window.scrollY < listTop) {
            return;
        }

        scrollToY(listTop, smooth);
    }

    /** Everything that depends on the reading position: progress, steps timeline, sticky chips and floating button. */
    sync() {
        const root = document.documentElement;
        const scroller = document.scrollingElement || root;
        const y = window.scrollY;
        const viewportHeight = window.innerHeight;
        const max = scroller.scrollHeight - viewportHeight;

        root.style.setProperty('--sp', max > 0 ? (y / max).toFixed(4) : 0);
        root.toggleAttribute('data-x-sc', y > 8);
        root.style.setProperty('--hy', Math.min(y, 1000).toFixed(0));

        if (this.state.view !== 'home') {
            root.removeAttribute('data-x-cta');

            return;
        }

        // the steps timeline fills up to a reading line at 62% of the viewport
        const timeline = document.getElementById('tlw');

        if (timeline) {
            const readingLine = viewportHeight * 0.62;

            root.style.setProperty(
                '--tl',
                clamp((readingLine - topOf(timeline) - 22) / (timeline.offsetHeight - 62)).toFixed(3),
            );
            timeline
                .querySelectorAll('.st')
                .forEach((step) => step.toggleAttribute('data-x-on', topOf(step) + 22 < readingLine));
        }

        const chips = document.getElementById('chips');

        if (chips) {
            chips.toggleAttribute('data-x-st', topOf(chips) <= HEADER_HEIGHT + 0.5);
            root.style.setProperty('--cp2', ((this.state.areaIndex + 1) / this.props.catalog.areas.length).toFixed(3));
        }

        // the floating contact button shows between the hero button and the contact section
        const heroButton = document.getElementById('hcta');
        const contact = document.getElementById('contato');
        const showFloatingButton =
            !this.state.menuOpen &&
            heroButton &&
            contact &&
            topOf(heroButton) + heroButton.offsetHeight < HEADER_HEIGHT &&
            topOf(contact) > viewportHeight - 60;

        root.toggleAttribute('data-x-cta', !!showFloatingButton);
    }

    updated(previous) {
        const state = this.state;
        const pageChanged = previous.view !== state.view || previous.serviceIndex !== state.serviceIndex;

        if (!this.restoringHistory && pageChanged) {
            this.props.router.push(state.view, this.props.catalog.services[state.serviceIndex]);
        }

        requestAnimationFrame(() => this.reveal());

        if (state.view === 'home' && previous.areaIndex !== state.areaIndex) {
            requestAnimationFrame(() => {
                this.scrollChipIntoView(state.areaIndex, true);
                this.sync();

                if (prefersReducedMotion) {
                    return;
                }

                document.querySelectorAll('#svl .ah, #svl li, #svl .nxa').forEach((element, index) =>
                    element.animate(
                        [
                            { opacity: 0, transform: 'translateY(14px)' },
                            { opacity: 1, transform: 'none' },
                        ],
                        {
                            duration: 520,
                            delay: Math.min(index, 7) * 55,
                            easing: EASE,
                            fill: 'backwards',
                        },
                    ),
                );
            });
        }

        if (pageChanged) {
            if (state.view === 'home' && state.returnTo) {
                const { areaIndex, serviceIndex } = state.returnTo;

                this.state.returnTo = null;
                requestAnimationFrame(() => {
                    this.showArea(areaIndex);
                    this.scrollChipIntoView(areaIndex, false);
                    this.highlightRow(serviceIndex);
                    this.sync();
                });
            } else {
                window.scrollTo(0, 0);
                requestAnimationFrame(() => this.sync());
            }
        }

        if (previous.menuOpen !== state.menuOpen) {
            document.documentElement.style.overflow = state.menuOpen ? 'hidden' : '';
            requestAnimationFrame(() => {
                document.querySelector(state.menuOpen ? '#menu .mx' : '.hd .mb')?.focus({ preventScroll: true });
                this.sync();
            });
        }
    }

    /** Focuses the row of the service the reader came back from and flashes it. */
    highlightRow(serviceIndex) {
        const row = document.querySelector(`[data-sid="${serviceIndex}"]`);

        if (!row) {
            return;
        }

        row.focus({ preventScroll: true });

        if (!prefersReducedMotion) {
            row.animate([{ background: 'rgba(253,253,253,0.12)' }, { background: 'rgba(253,253,253,0)' }], {
                duration: 1600,
                easing: 'ease-out',
            });
        }
    }

    viewModel() {
        const { catalog } = this.props;
        const { areas, services } = catalog;
        const state = this.state;

        const openService = (serviceIndex) => this.setState({ view: 'detail', serviceIndex, menuOpen: false });
        const serviceItems = services.map((service, index) => ({
            ...service,
            serviceIndex: index,
            label: catalog.areaOf(service).tab,
            open: () => openService(index),
        }));

        // menu entries close the menu, then act on the next frame
        const closeMenuThen = (action) => (event) => {
            event?.preventDefault?.();
            this.setState({ menuOpen: false });
            requestAnimationFrame(() => action());
        };
        // actions on the list switch to it first when a service is open
        const onList = (action) => () => {
            if (this.state.view !== 'home') {
                this.setState({ view: 'home' });
                requestAnimationFrame(() => requestAnimationFrame(action));
            } else {
                action();
            }
        };
        const goToContact = closeMenuThen(onList(() => this.scrollToSection('contato', true)));

        const areaCards = areas.map((area, index) => ({
            ...areaCard(area, catalog, () => this.showArea(index, { smooth: true })),
            glowOpacity: index === state.carouselIndex ? 0.95 : 0.5,
            glowScale: index === state.carouselIndex ? 1.1 : 1,
        }));

        const carouselDots = areas.map((area, index) => {
            const current = index === state.carouselIndex;

            return {
                width: current ? '24px' : '8px',
                background: current ? '#fdfdfd' : '#4b4b4c',
                current: current ? 'true' : 'false',
                ariaLabel: 'Área ' + area.n + ': ' + area.tab,
                select: () =>
                    document
                        .getElementById('car')
                        ?.scrollTo({
                            left: index * CAROUSEL_STRIDE,
                            behavior: prefersReducedMotion ? 'auto' : 'smooth',
                        }),
            };
        });

        const chips = areas.map((area, index) => {
            const selected = index === state.areaIndex;

            return {
                tab: area.tab,
                pressed: selected ? 'true' : 'false',
                select: () => this.showArea(index, { onlyIfPast: true }),
                background: selected ? '#fdfdfd' : 'rgba(9,9,10,0.35)',
                textColor: selected ? '#09090a' : '#c9c9ca',
                borderColor: selected ? '#fdfdfd' : 'rgba(253,253,253,0.16)',
            };
        });

        const area = areas[state.areaIndex];
        const nextArea = areas[state.areaIndex + 1];
        const selectedArea = {
            id: area.id,
            headingId: area.id + '-t',
            n: area.n,
            name: area.name,
            intro: area.intro,
            countLabel: countLabel(catalog.servicesIn(area).length),
            rows: serviceItems
                .filter((service) => service.cat === area.id)
                .map((service, index) => ({ ...service, index, position: pad(index + 1) })),
            hasNext: Boolean(nextArea),
            nextLabel: nextArea ? nextArea.tab : '',
            openNext: () => this.showArea(state.areaIndex + 1, { smooth: true }),
        };

        const service = services[state.serviceIndex];
        const serviceArea = catalog.areaOf(service);
        const related = relatedServices(serviceItems, state.serviceIndex, catalog);

        return {
            isHome: state.view === 'home',
            isDetail: state.view === 'detail',

            areaCards,
            carouselScrolled: (event) => {
                const index = clamp(Math.round(event.currentTarget.scrollLeft / CAROUSEL_STRIDE), 0, areas.length - 1);

                if (index !== this.state.carouselIndex) {
                    this.setState({ carouselIndex: index });
                }
            },
            carouselDots,
            carouselCounter: state.carouselIndex + 1 + ' / ' + areas.length,

            steps: withDelays(catalog.steps, 60),

            chips,
            // the list shows only the selected area
            shownAreas: [selectedArea],

            service,
            serviceArea,
            included: includedItems(service, 80),
            relatedServices: related.items,
            relatedTitle: related.title,
            backToArea: () => {
                const areaIndex = areas.indexOf(serviceArea);

                this.setState({
                    view: 'home',
                    areaIndex,
                    returnTo: { areaIndex, serviceIndex: state.serviceIndex },
                });
            },

            faq: withDelays(catalog.faq, 60),

            scrollToTop: () => scrollToY(0, true),
            scrollToServices: () => this.scrollToSection('servicos', true),
            scrollToContact: () => this.scrollToSection('contato', true),
            goToContact,

            menuOpen: state.menuOpen ? 'true' : 'false',
            menuInert: state.menuOpen ? undefined : true,
            screenInert: state.menuOpen ? true : undefined,
            openMenu: () => {
                document.documentElement.removeAttribute('data-x-cta');
                this.setState({ menuOpen: true });
            },
            closeMenu: () => this.setState({ menuOpen: false }),
            closeMenuOnEscape: (event) => {
                if (event.key === 'Escape') {
                    this.setState({ menuOpen: false });
                }
            },
            menuLinks: [
                { label: 'Início', open: closeMenuThen(() => location.assign('/')) },
                { label: 'Sobre', open: closeMenuThen(() => location.assign('/#foundations')) },
                {
                    label: 'Serviços',
                    current: 'page',
                    open: closeMenuThen(onList(() => this.scrollToSection('servicos', true))),
                },
                { label: 'Comunidade', open: closeMenuThen(() => location.assign('/#community')) },
                { label: 'Contato', open: goToContact },
            ].map((link, index) => ({ ...link, index })),
            menuAreas: areas.map((menuArea, index) => ({
                tab: menuArea.tab,
                open: closeMenuThen(onList(() => this.showArea(index, { smooth: true }))),
            })),
        };
    }
}
