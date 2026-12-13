<script setup>
import { onMounted, onBeforeUnmount, ref } from 'vue';
import HeroSection from './sections/HeroSection.vue';
import WorksSection from './sections/WorksSection.vue';
import AboutSection from './sections/AboutSection.vue';
import ContactSection from './sections/ContactSection.vue';

const open = ref(false);
const active = ref('');

const links = [
    { id: 'works', label: 'Featured Works' },
    { id: 'about', label: 'About' },
    { id: 'contact', label: 'Contact' },
];

// Highlight the menu item for the section on screen.
let observer;
onMounted(() => {
    observer = new IntersectionObserver(
        (entries) => entries.forEach((e) => e.isIntersecting && (active.value = e.target.id)),
        { rootMargin: '-45% 0px -50% 0px' },
    );
    ['top', ...links.map((l) => l.id)].forEach((id) => {
        const el = document.getElementById(id);
        if (el) observer.observe(el);
    });

    // Old links such as /about or /contact go to that section.
    const old = location.pathname.replace(/\/$/, '').split('/').pop();
    if (links.some((l) => l.id === old)) {
        document.getElementById(old)?.scrollIntoView();
    }
});
onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-line/70 bg-ink/85 backdrop-blur-md">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a href="#top" class="flex items-center gap-2 font-display text-lg font-bold tracking-tight text-white">
                <span class="rec-dot inline-block size-2.5 rounded-full bg-accent"></span>
                <span>Richard<span class="text-accent">.</span>Loquillano</span>
            </a>

            <div class="hidden items-center gap-1 sm:flex">
                <a
                    v-for="l in links.filter((l) => l.id !== 'contact')"
                    :key="l.id"
                    :href="`#${l.id}`"
                    class="rounded-full px-4 py-2 text-sm transition hover:text-white"
                    :class="active === l.id ? 'bg-white/5 text-white' : 'text-zinc-400'"
                >
                    {{ l.label }}
                </a>
                <a
                    href="#contact"
                    class="ml-2 rounded-full bg-accent px-4 py-2 text-sm font-semibold text-white transition hover:bg-accent-soft"
                >
                    Contact
                </a>
            </div>

            <button
                class="-mr-2 flex size-11 items-center justify-center text-zinc-300 sm:hidden"
                @click="open = !open"
                :aria-expanded="open"
                aria-label="Menu"
            >
                <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path v-if="!open" d="M4 7h16M4 12h16M4 17h16" />
                    <path v-else d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </nav>

        <div v-if="open" class="border-t border-line px-5 pb-3 sm:hidden">
            <a
                v-for="l in links"
                :key="l.id"
                :href="`#${l.id}`"
                class="block py-3 text-base"
                :class="active === l.id ? 'text-accent' : 'text-zinc-300'"
                @click="open = false"
            >
                {{ l.label }}
            </a>
        </div>
    </header>

    <main>
        <HeroSection />
        <WorksSection />
        <AboutSection />
        <ContactSection />
    </main>

    <footer class="border-t border-line/70">
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-5 py-8 text-center text-sm text-zinc-500 sm:flex-row sm:text-left"
        >
            <p>© {{ new Date().getFullYear() }} Richard Loquillano. Video Editor, Philippines.</p>
            <div class="flex gap-5">
                <a href="https://www.facebook.com/chard.loquii/" target="_blank" rel="noopener" class="hover:text-white">Facebook</a>
                <a href="mailto:almonterichardaaron@gmail.com" class="hover:text-white">Email</a>
            </div>
        </div>
    </footer>
</template>
