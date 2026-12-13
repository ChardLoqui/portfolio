<script setup>
import { ref, watch } from "vue";
import { useRoute } from "vue-router";

const open = ref(false);
const route = useRoute();
watch(
    () => route.path,
    () => (open.value = false)
);

const links = [
    { to: "/", label: "Featured Works" },
    { to: "/about", label: "About" },
    { to: "/contact", label: "Contact" },
];
</script>

<template>
    <header
        class="sticky top-0 z-40 border-b border-line/70 bg-ink/80 backdrop-blur-md"
    >
        <nav
            class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4"
        >
            <RouterLink
                to="/"
                class="flex items-center gap-2 font-display text-lg font-bold tracking-tight text-white"
            >
                <span
                    class="rec-dot inline-block size-2.5 rounded-full bg-accent"
                ></span>
                <span>Richard<span class="text-accent">.</span>Loquillano</span>
            </RouterLink>

            <div class="hidden items-center gap-1 sm:flex">
                <RouterLink
                    v-for="l in links.filter((l) => l.to !== '/contact')"
                    :key="l.to"
                    :to="l.to"
                    class="rounded-full px-4 py-2 text-sm text-zinc-400 transition hover:text-white"
                    exact-active-class="!text-white bg-white/5"
                >
                    {{ l.label }}
                </RouterLink>
                <RouterLink
                    to="/contact"
                    class="ml-2 rounded-full bg-accent px-4 py-2 text-sm font-semibold text-white transition hover:bg-accent-soft"
                >
                    Contact
                </RouterLink>
            </div>

            <button
                class="text-zinc-300 sm:hidden"
                @click="open = !open"
                aria-label="Menu"
            >
                <svg
                    class="size-6"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                >
                    <path v-if="!open" d="M4 7h16M4 12h16M4 17h16" />
                    <path v-else d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </nav>
        <div v-if="open" class="border-t border-line px-5 pb-4 sm:hidden">
            <RouterLink
                v-for="l in links"
                :key="l.to"
                :to="l.to"
                class="block py-3 text-zinc-300"
                exact-active-class="!text-accent"
            >
                {{ l.label }}
            </RouterLink>
        </div>
    </header>

    <main class="min-h-[calc(100vh-10rem)]">
        <RouterView v-slot="{ Component }">
            <Transition name="page" mode="out-in">
                <component :is="Component" />
            </Transition>
        </RouterView>
    </main>

    <footer class="border-t border-line/70">
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-5 py-8 text-sm text-zinc-500 sm:flex-row"
        >
            <p>
                © {{ new Date().getFullYear() }} Richard Loquillano · Video
                Editor · Philippines
            </p>
            <div class="flex gap-5">
                <a
                    href="https://www.facebook.com/chard.loquii/"
                    target="_blank"
                    rel="noopener"
                    class="hover:text-white"
                    >Facebook</a
                >
                <a
                    href="mailto:almonterichardaaron@gmail.com"
                    class="hover:text-white"
                    >Email</a
                >
            </div>
        </div>
    </footer>
</template>
