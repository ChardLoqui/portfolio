<script setup>
import { onMounted, onBeforeUnmount, ref, watch } from "vue";
import VideoCard from "../components/VideoCard.vue";
import SocialEmbed from "../components/SocialEmbed.vue";
import ExternalIcon from "../components/ExternalIcon.vue";
import { videos, reels } from "../data/works.js";

const playing = ref(null);
const onKey = (e) => e.key === "Escape" && (playing.value = null);

onMounted(() => window.addEventListener("keydown", onKey));
onBeforeUnmount(() => window.removeEventListener("keydown", onKey));

// Phones and tablets cannot play Google Drive videos inside the page
// (Safari blocks the cookies the Drive player needs). On those devices,
// open the video in Google Drive. Computers use the popup player.
const isTouch = () =>
    window.matchMedia("(pointer: coarse)").matches ||
    /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

function play(v) {
    if (isTouch()) {
        window.open(v.url, "_blank", "noopener");
    } else {
        playing.value = v;
    }
}

// Stop the page behind the player from scrolling.
watch(playing, (v) => (document.body.style.overflow = v ? "hidden" : ""));
</script>

<template>
    <section
        id="works"
        class="mx-auto max-w-6xl scroll-mt-20 px-5 py-16 sm:py-24"
    >
        <div
            class="mb-8 flex items-end justify-between gap-4 border-b border-line pb-4"
        >
            <h2 class="font-display text-3xl font-bold text-white sm:text-4xl">
                Featured Works
            </h2>
            <span class="text-sm text-zinc-500"
                >{{ videos.length + reels.length }} projects</span
            >
        </div>

        <h3
            class="mb-5 flex flex-wrap items-baseline gap-x-3 font-display text-xl font-semibold text-white"
        >
            Short-form
            <span class="text-sm font-normal text-zinc-500"
                >TikTok and Instagram</span
            >
        </h3>

        <!-- Phones: swipe sideways. Larger screens: grid. -->
        <div
            class="-mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto px-5 pb-4 [scrollbar-width:none] sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-5 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-3"
        >
            <SocialEmbed
                v-for="s in reels"
                :key="s.id"
                :item="s"
                class="w-[78%] max-w-[320px] shrink-0 snap-center sm:w-auto sm:max-w-none"
            />
        </div>
        <p class="mt-2 text-center text-xs text-zinc-500 sm:hidden">
            Swipe to see more reels.
        </p>

        <h3 class="mt-14 mb-5 font-display text-xl font-semibold text-white">
            Other Sample Projects
        </h3>
        <div class="grid gap-4 sm:grid-cols-2 sm:gap-5">
            <VideoCard
                v-for="v in videos"
                :key="v.id"
                :video="v"
                @play="play(v)"
            />
        </div>

        <!-- Video player -->
        <Transition name="page">
            <div
                v-if="playing"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black p-3 sm:p-6"
                @click.self="playing = null"
            >
                <button
                    class="absolute top-3 right-3 flex size-11 items-center justify-center rounded-full bg-white/10 text-zinc-200 hover:bg-white/20"
                    @click="playing = null"
                    aria-label="Close"
                >
                    <svg
                        class="size-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                    >
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
                <div class="w-full max-w-5xl">
                    <div
                        class="aspect-video w-full overflow-hidden rounded-xl bg-black"
                    >
                        <iframe
                            :src="playing.embed"
                            class="size-full"
                            allow="autoplay; fullscreen"
                            allowfullscreen
                            frameborder="0"
                            :title="playing.title"
                        ></iframe>
                    </div>
                    <div
                        class="mt-3 flex flex-col gap-1 sm:flex-row sm:items-baseline sm:justify-between sm:gap-4"
                    >
                        <p class="font-display text-lg text-white">
                            {{ playing.title }}
                            <span class="ml-2 text-sm text-zinc-500">{{
                                playing.tag
                            }}</span>
                        </p>
                        <a
                            :href="playing.url"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center gap-1 text-sm text-zinc-400 hover:text-white"
                        >
                            Open in Google Drive <ExternalIcon />
                        </a>
                    </div>
                </div>
            </div>
        </Transition>
    </section>
</template>
