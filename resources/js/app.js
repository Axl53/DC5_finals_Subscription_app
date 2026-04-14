import '../css/app.css'
import './bootstrap'

import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import axios from 'axios'

window.axios = axios
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'

const getInitialPage = () => {
    const pageScript = document.querySelector('script[data-page="app"][type="application/json"]')

    if (!pageScript?.textContent) {
        throw new Error('Inertia initial page data was not found in the DOM.')
    }

    return JSON.parse(pageScript.textContent)
}

const boot = () =>
    createInertiaApp({
        id: 'app',
        page: getInitialPage(),
        resolve: name => {
            const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
            return pages[`./Pages/${name}.vue`]
        },
        setup({ el, App, props, plugin }) {
            createApp({ render: () => h(App, props) })
                .use(plugin)
                .mount(el)
        },
    })

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true })
} else {
    boot()
}
