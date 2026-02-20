import '../css/app.css'
import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h, DefineComponent } from 'vue';

createInertiaApp({
  // This 'name' matches the string you return in your Controller/Route
  resolve: name => {
    const pages = import.meta.glob<DefineComponent>('./pages/**/*.vue', { eager: true });
    return pages[`./pages/${name}.vue`];
  },
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .mount(el);
  },
});