/**
 * Entry point: mounts the desktop or the mobile page over the plain HTML version the server rendered in #root.
 * The data comes from the JSON island the server prints in the page.
 */
import { MobilePage } from './mobile.js';
import { createRouter } from './router.js';
import { createCatalog } from './shared.js';
import { WebPage } from './web.js';

const mobile = matchMedia('(max-width: 980px)');
const data = JSON.parse(document.getElementById('services-page-data').textContent);
const catalog = createCatalog(data);
const router = createRouter({ ...data.routes, services: catalog.services });
const Page = mobile.matches ? MobilePage : WebPage;

new Page({ catalog, router }).mount(
    document.getElementById(mobile.matches ? 'mobile-template' : 'web-template'),
    document.getElementById('root'),
);

// the markup differs between desktop and mobile: crossing the breakpoint reloads the page
mobile.addEventListener('change', () => location.reload());
