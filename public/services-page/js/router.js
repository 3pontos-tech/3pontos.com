/**
 * Keeps the URL in step with the page: basePath lists the services and basePath/{slug} opens one.
 * Laravel serves both, so every service has its own indexable URL.
 */
export function createRouter({ basePath, indexTitle, titleSuffix, services }) {
    const servicePath = new RegExp(`^${basePath}/([^/]+)$`);

    const title = (view, service) => (view === 'detail' && service ? service.title + titleSuffix : indexTitle);

    /** The view the current URL asks for. */
    function current() {
        const match = location.pathname.replace(/\/+$/, '').match(servicePath);

        if (match) {
            const slug = decodeURIComponent(match[1]);
            const serviceIndex = services.findIndex((service) => service.slug === slug);

            if (serviceIndex >= 0) {
                return { view: 'detail', serviceIndex };
            }
        }

        return { view: 'home', serviceIndex: 0 };
    }

    /** Adds the view to the browser history and updates the title and the canonical URL. */
    function push(view, service) {
        const path = view === 'detail' ? `${basePath}/${service.slug}` : basePath;

        if (location.pathname !== path) {
            history.pushState({}, '', path);
        }

        document.title = title(view, service);
        document.querySelector('link[rel="canonical"]')?.setAttribute('href', location.origin + path);
    }

    return { current, push, title };
}
