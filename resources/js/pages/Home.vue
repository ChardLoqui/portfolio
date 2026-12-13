<script setup>
import { onMounted, onBeforeUnmount, ref } from "vue";
import LocalVideoCard from "../components/LocalVideoCard.vue";
import SocialEmbed from "../components/SocialEmbed.vue";
import PhotoCredit from "../components/PhotoCredit.vue";

const local = ref([]);
const social = ref([]);
const loading = ref(true);
const playing = ref(null);

const onKey = (e) => e.key === "Escape" && (playing.value = null);

onMounted(async () => {
    window.addEventListener("keydown", onKey);
    try {
        const data = await (await fetch("/api/works")).json();
        local.value = data.local;
        social.value = data.social;
    } finally {
        loading.value = false;
    }
});
onBeforeUnmount(() => window.removeEventListener("keydown", onKey));
</script>

<template>
    <div>
        <!-- Hero -->
        <section class="relative overflow-hidden">
            <div
                class="pointer-events-none absolute -top-40 left-1/3 h-[480px] w-[880px] -translate-x-1/2 rounded-full bg-accent/15 blur-3xl"
            ></div>
            <div
                class="relative mx-auto grid max-w-6xl items-center gap-12 px-5 pt-16 pb-14 sm:pt-24 lg:grid-cols-[1.15fr_1fr]"
            >
                <div>
                    <p
                        class="mb-5 inline-flex items-center gap-2 rounded-full border border-line bg-panel px-3 py-1 text-xs tracking-[0.2em] text-zinc-400 uppercase"
                    >
                        <span
                            class="rec-dot size-1.5 rounded-full bg-accent"
                        ></span>
                        Available for projects
                    </p>
                    <h1
                        class="font-display text-5xl leading-[1.02] font-bold tracking-tight text-white sm:text-6xl xl:text-7xl"
                    >
                        No over-editing.<br />
                        <span
                            class="bg-gradient-to-r from-accent to-amber-300 bg-clip-text text-transparent"
                            >Just impact.</span
                        >
                    </h1>
                    <p class="mt-6 max-w-xl text-lg text-zinc-400">
                        I'm Richard — a video editor from the Philippines
                        specializing in car edits, real estate videos and
                        high-energy montages.
                        <span class="text-zinc-200">1M+ views</span> generated
                        across client projects.
                    </p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a
                            href="#works"
                            class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-ink transition hover:bg-zinc-200"
                            >See my work ↓</a
                        >
                        <RouterLink
                            to="/contact"
                            class="rounded-full border border-line px-6 py-3 text-sm font-semibold text-white transition hover:border-zinc-500"
                        >
                            Let's work together
                        </RouterLink>
                    </div>
                </div>

                <figure class="relative">
                    <div
                        class="absolute -inset-3 -rotate-2 rounded-3xl border border-accent/30"
                    ></div>
                    <img
                        src="/images/richard.jpg"
                        alt="Richard Loquillano"
                        class="relative aspect-[4/3] w-full rounded-3xl object-cover object-[60%_center] shadow-2xl shadow-black/60"
                    />
                    <figcaption class="absolute right-4 bottom-4">
                        <PhotoCredit />
                    </figcaption>
                </figure>
            </div>
        </section>

        <!-- Featured works -->
        <section id="works" class="mx-auto max-w-6xl scroll-mt-20 px-5 pb-24">
            <div
                class="mb-8 flex items-end justify-between border-b border-line pb-4"
            >
                <h2
                    class="font-display text-3xl font-bold text-white sm:text-4xl"
                >
                    Featured Works
                </h2>
                <span class="text-sm text-zinc-500"
                    >{{ local.length + social.length }} projects</span
                >
            </div>

            <div v-if="loading" class="grid gap-5 sm:grid-cols-2">
                <div
                    v-for="n in 4"
                    :key="n"
                    class="aspect-video animate-pulse rounded-2xl bg-panel"
                ></div>
            </div>

            <template v-else>
                <div v-if="local.length" class="grid gap-5 sm:grid-cols-2">
                    <LocalVideoCard
                        v-for="v in local"
                        :key="v.file"
                        :video="v"
                        @play="playing = v"
                    />
                </div>

                <h3
                    v-if="social.length"
                    class="mt-16 mb-6 flex items-baseline gap-3 font-display text-xl font-semibold text-white"
                >
                    Client reels
                    <span class="text-sm font-normal text-zinc-500"
                        >TikTok &amp; Instagram</span
                    >
                </h3>
                <div
                    class="grid grid-cols-1 gap-5 min-[480px]:grid-cols-2 lg:grid-cols-3"
                >
                    <SocialEmbed v-for="s in social" :key="s.id" :item="s" />
                </div>
            </template>
        </section>

        <!-- Lightbox player -->
        <Transition name="page">
            <div
                v-if="playing"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4 backdrop-blur"
                @click.self="playing = null"
            >
                <button
                    class="absolute top-4 right-5 text-4xl text-zinc-400 hover:text-white"
                    @click="playing = null"
                    aria-label="Close"
                >
                    ×
                </button>
                <div class="w-full max-w-5xl">
                    <video
                        :src="playing.src"
                        controls
                        autoplay
                        playsinline
                        class="max-h-[80vh] w-full rounded-xl bg-black"
                    ></video>
                    <p class="mt-3 font-display text-lg text-white">
                        {{ playing.title }}
                        <span class="ml-2 text-sm text-zinc-500">{{
                            playing.tag
                        }}</span>
                    </p>
                </div>
            </div>
        </Transition>
    </div>
</template>
