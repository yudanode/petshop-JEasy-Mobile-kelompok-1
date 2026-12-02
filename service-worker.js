'use strict';

const CACHE_PREFIX = 'petshop-static-';
const CACHE_NAME = `${CACHE_PREFIX}v1`;
const APP_SCOPE = '/petshop/';
const OFFLINE_URL = `${APP_SCOPE}offline.html`;

const STATIC_ASSETS = [
    OFFLINE_URL,
    `${APP_SCOPE}assets/icons/icon-192.png`,
    `${APP_SCOPE}assets/icons/icon-512.png`,
    `${APP_SCOPE}assets/css/style.css`,
    `${APP_SCOPE}assets/css/stock.css`,
    `${APP_SCOPE}assets/js/app.js`,
    `${APP_SCOPE}assets/js/stock.js`,
    `${APP_SCOPE}assets/jeasyui/jquery.min.js`,
    `${APP_SCOPE}assets/jeasyui/jquery.easyui.min.js`,
    `${APP_SCOPE}assets/jeasyui/jquery.easyui.mobile.js`,
    `${APP_SCOPE}assets/jeasyui/themes/default/easyui.css`,
    `${APP_SCOPE}assets/jeasyui/themes/mobile.css`,
    `${APP_SCOPE}assets/jeasyui/themes/icon.css`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/accordion_arrows.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/blank.gif`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/calendar_arrows.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/combo_arrow.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/datagrid_icons.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/datebox_arrow.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/layout_arrows.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/loading.gif`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/menu_arrows.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/messager_icons.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/messager_icons16.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/pagination_icons.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/panel_tools.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/passwordbox_close.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/passwordbox_open.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/searchbox_button.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/slider_handle.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/spinner_arrows.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/tabs_icons.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/tagbox_icons.png`,
    `${APP_SCOPE}assets/jeasyui/themes/default/images/tree_icons.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/back.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/blank.gif`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/cancel.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/clear.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/cut.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/edit_add.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/edit_remove.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/filesave.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/filter.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/help.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/large_chart.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/large_clipart.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/large_picture.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/large_shapes.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/large_smartart.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/lock.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/man.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/mini_add.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/mini_edit.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/mini_refresh.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/more.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/no.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/ok.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/pencil.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/print.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/redo.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/reload.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/search.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/sum.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/tip.png`,
    `${APP_SCOPE}assets/jeasyui/themes/icons/undo.png`
];

const STATIC_ASSET_PATHS = new Set(
    STATIC_ASSETS.map((asset) => new URL(asset, self.location.origin).pathname)
);

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(STATIC_ASSETS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => Promise.all(
                cacheNames
                    .filter((name) => name.startsWith(CACHE_PREFIX) && name !== CACHE_NAME)
                    .map((name) => caches.delete(name))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (url.origin !== self.location.origin) {
        return;
    }

    const isApiRequest = url.pathname.startsWith(`${APP_SCOPE}api/`);
    const isMutation = ['POST', 'PUT', 'PATCH', 'DELETE'].includes(request.method);

    if (isApiRequest || isMutation) {
        event.respondWith(fetch(request, { cache: 'no-store' }));
        return;
    }

    if (request.method !== 'GET') {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request, { cache: 'no-store' })
                .catch(() => caches.open(CACHE_NAME)
                    .then((cache) => cache.match(OFFLINE_URL)))
        );
        return;
    }

    if (url.search === '' && STATIC_ASSET_PATHS.has(url.pathname)) {
        event.respondWith(
            caches.open(CACHE_NAME)
                .then((cache) => cache.match(request)
                    .then((cachedResponse) => cachedResponse || fetch(request)))
        );
    }
});
