import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import '@/styles/global.css'
import reveal from '@/directives/reveal'

const appElement = document.getElementById('app')
const pageData = appElement?.getAttribute('data-page')
let page = null

try {
  page = pageData ? JSON.parse(pageData) : null
} catch (e) {
  console.error('Failed to parse page data:', e)
}

console.log('Page data:', page)

if (page && typeof page === 'object' && page.component) {
  createInertiaApp({
    resolve: name => {
      const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
      const component = pages[`./Pages/${name}.vue`]
      if (!component) {
        console.error(`Component not found: ./Pages/${name}.vue`)
        console.log('Available pages:', Object.keys(pages))
      }
      return component
    },
    setup({ el, App, props, plugin }) {
      createApp({ render: () => h(App, props) })
        .use(plugin)
        .directive('reveal', reveal)
        .mount(el)
    },
    page,
    version: page?.version || '1.0',
  })
} else {
  console.error('No page data found or page component missing', { page, isObject: typeof page === 'object', hasComponent: page?.component })
}
