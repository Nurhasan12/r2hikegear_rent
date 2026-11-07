import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm.js';
import '../css/navigation.css';
import { registerAdminPagination } from './admin-pagination';
import { registerRentalCheckout } from './rental-checkout';
import { registerHolidayNotice } from './holiday-notice';
import { registerVoucherShare } from './voucher-share';
import { registerAlerts } from './alerts';

const disposeAlerts = registerAlerts();

registerAdminPagination(Alpine);
registerRentalCheckout(Alpine);
registerHolidayNotice(Alpine);
registerVoucherShare(Alpine);

const read = (storage, key, fallback) => {
    try { return JSON.parse(storage.getItem(key)) ?? fallback; } catch { return fallback; }
};
const write = (storage, key, value) => {
    try { storage.setItem(key, JSON.stringify(value)); } catch { /* Storage can be unavailable. */ }
};
const user = document.body.dataset.navigationUser || 'guest';
const storageKey = (name) => `r2-navigation:${user}:${name}`;

Alpine.store('adminNavigation', {
    open: window.innerWidth >= 768 && read(localStorage, 'admin-sidebar-open', true),
    desktop: window.innerWidth >= 768,
    setOpen(value) {
        this.open = Boolean(value);
        this.apply();
        if (this.desktop) write(localStorage, 'admin-sidebar-open', this.open);
    },
    apply() { document.documentElement.dataset.adminSidebar = this.open ? 'open' : 'closed'; },
    resize() {
        const desktop = window.innerWidth >= 768;
        if (desktop === this.desktop) return;
        this.desktop = desktop;
        this.setOpen(desktop && read(localStorage, 'admin-sidebar-open', true));
    },
});
Alpine.data('adminLayout', () => ({
    get sidebarOpen() { return this.$store.adminNavigation.open; },
    set sidebarOpen(value) { this.$store.adminNavigation.setOpen(value); },
    get desktop() { return this.$store.adminNavigation.desktop; },
    resizeSidebar() { this.$store.adminNavigation.resize(); },
}));
Alpine.data('sidebarGroup', (key) => ({
    expanded: read(localStorage, storageKey(`group:${key}`), true),
    toggle() {
        this.expanded = !this.expanded;
        write(localStorage, storageKey(`group:${key}`), this.expanded);
    },
}));
Alpine.data('navigationTabs', (initial, parameter = 'tab') => ({
    tab: initial,
    get activeTab() { return this.tab; },
    set activeTab(value) { this.tab = value; },
    get reportTab() { return this.tab; },
    selectTab(value) {
        this.tab = value;
        const url = new URL(location.href);
        url.searchParams.set(parameter, value);
        history.replaceState(history.state, '', url);
    },
}));

// Only explicit GET filters use this directive. POST actions and downloads are untouched.
Alpine.directive('navigate-get', (form, _, { cleanup }) => {
    const submit = (event) => {
        if (event.defaultPrevented || form.method.toLowerCase() !== 'get') return;
        if (form.target && form.target !== '_self') return;
        const button = event.submitter;
        const url = new URL(button?.hasAttribute('formaction') ? button.formAction : form.action, location.href);
        const fields = new FormData(form);
        if (button?.name) fields.append(button.name, button.value);
        url.search = new URLSearchParams(fields).toString();
        if (url.origin !== location.origin || url.searchParams.has('export') || /\/(export|download)(\/|$)/.test(url.pathname)) return;
        event.preventDefault();
        Livewire.navigate(url.href, { preserveScroll: true });
    };
    form.addEventListener('submit', submit);
    cleanup(() => form.removeEventListener('submit', submit));
});

const controller = new AbortController();
const options = { signal: controller.signal };
const scroller = () => document.querySelector('[data-page-scroll]') || document.scrollingElement;
const sidebar = () => document.querySelector('#admin-sidebar nav');
let currentPath = location.pathname;
let pending = null;
let navigating = false;
let revealObserver;
let scrollFrame;

function snapshot() {
    return { top: scroller()?.scrollTop || 0, left: scroller()?.scrollLeft || 0, sidebar: sidebar()?.scrollTop || 0 };
}
function remember() {
    const position = snapshot();
    write(sessionStorage, storageKey(`scroll:${currentPath}`), position);
    return position;
}
function keepHeight(top) {
    const scroll = scroller();
    const page = document.querySelector('[data-page-scroll] .overview, .member-space');
    if (!scroll || !page) return;
    const needed = top + scroll.clientHeight;
    if (scroll.scrollHeight < needed) page.style.minHeight = `${page.offsetHeight + needed - scroll.scrollHeight}px`;
}
function restore(position) {
    if (!position) return;
    keepHeight(position.top);
    scroller()?.scrollTo({ top: position.top, left: position.left, behavior: 'instant' });
    if (sidebar()) sidebar().scrollTop = position.sidebar;
}
function updateNavbar() {
    const nav = document.getElementById('main-nav');
    if (!nav) return;
    nav.classList.toggle('scrolled-nav', window.scrollY > 100);
    nav.classList.toggle('glass-nav', window.scrollY <= 100);
}
function initializePage() {
    updateNavbar();
    revealObserver?.disconnect();
    revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            if (!isIntersecting) return;
            target.classList.add('active');
            revealObserver.unobserve(target);
        });
    }, { threshold: .05, rootMargin: '0px 0px -50px 0px' });
    document.querySelectorAll('.reveal, .reveal-scale').forEach(el => revealObserver.observe(el));
}

document.addEventListener('scroll', () => {
    updateNavbar();
    if (navigating || scrollFrame) return;
    scrollFrame = requestAnimationFrame(() => { scrollFrame = null; if (!navigating) remember(); });
}, { ...options, capture: true, passive: true });

// Tab switches never request another page, and shorter panels cannot collapse the viewport.
document.addEventListener('click', (event) => {
    if (!event.target.closest('.fn-report-tabs a, .mm-tabs button, .rs-tabs button, .ms-tabs button, [data-select-member-tab]')) return;
    const position = snapshot();
    const page = document.querySelector('[data-page-scroll] .overview, .member-space');
    if (page) page.style.minHeight = `${page.offsetHeight}px`;
    requestAnimationFrame(() => { keepHeight(position.top); restore(position); });
}, { ...options, capture: true });

document.addEventListener('livewire:navigate', (event) => {
    const previous = remember();
    const destination = new URL(event.detail.url, location.href);
    pending = read(sessionStorage, storageKey(`scroll:${destination.pathname}`), previous);
    pending.sidebar = previous.sidebar;
    navigating = true;
}, options);
document.addEventListener('livewire:navigating', (event) => {
    revealObserver?.disconnect();
    event.detail.onSwap(() => {
        const state = Alpine.store('adminNavigation');
        state.resize();
        if (!state.desktop) state.setOpen(false);
        state.apply();
        restore(pending);
    });
}, options);
document.addEventListener('livewire:navigated', () => {
    currentPath = location.pathname;
    const position = pending || read(sessionStorage, storageKey(`scroll:${currentPath}`), null);
    Alpine.store('adminNavigation').apply();
    restore(position);
    initializePage();
    requestAnimationFrame(() => {
        restore(position);
        pending = null;
        navigating = false;
    });
}, options);

Livewire.start();

if (import.meta.hot) {
    import.meta.hot.dispose(() => {
        disposeAlerts();
        controller.abort();
        revealObserver?.disconnect();
        if (scrollFrame) cancelAnimationFrame(scrollFrame);
    });
}
