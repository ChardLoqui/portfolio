import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import App from './App.vue';
import { base } from './base';
import Home from './pages/Home.vue';
import About from './pages/About.vue';
import Contact from './pages/Contact.vue';

const router = createRouter({
    history: createWebHistory(base || '/'),
    routes: [
        { path: '/', component: Home, meta: { title: 'Featured Works' } },
        { path: '/about', component: About, meta: { title: 'About' } },
        { path: '/contact', component: Contact, meta: { title: 'Contact' } },
        { path: '/:pathMatch(.*)*', redirect: '/' },
    ],
    scrollBehavior: () => ({ top: 0 }),
});

router.afterEach((to) => {
    document.title = `${to.meta.title} — Richard Loquillano`;
});

createApp(App).use(router).mount('#app');
