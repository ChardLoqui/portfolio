<script setup>
import { ref } from 'vue';

defineProps({ video: Object });
defineEmits(['play']);

const preview = ref(null);
const hover = (on) => {
    const v = preview.value;
    if (!v) return;
    if (on) v.play().catch(() => {});
    else v.pause();
};
</script>

<template>
    <button
        class="group relative block aspect-video w-full overflow-hidden rounded-2xl border border-line bg-panel text-left"
        @click="$emit('play', video)"
        @mouseenter="hover(true)"
        @mouseleave="hover(false)"
    >
        <video
            ref="preview"
            :src="video.src + '#t=1'"
            preload="metadata"
            muted
            loop
            playsinline
            class="absolute inset-0 size-full object-cover transition duration-500 group-hover:scale-[1.03]"
        ></video>
        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/10 to-transparent"></div>

        <span class="absolute top-4 left-4 rounded-full bg-black/60 px-3 py-1 text-xs font-medium text-zinc-200 backdrop-blur">
            {{ video.tag }}
        </span>

        <span
            class="absolute top-1/2 left-1/2 flex size-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-ink shadow-xl transition group-hover:scale-110 group-hover:bg-accent group-hover:text-white"
        >
            <svg class="ml-1 size-6" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z" /></svg>
        </span>

        <p class="absolute right-4 bottom-4 left-4 font-display text-xl font-semibold text-white">{{ video.title }}</p>
    </button>
</template>
