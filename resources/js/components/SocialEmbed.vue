<script setup>
import ExternalIcon from './ExternalIcon.vue';

defineProps({ item: Object });
</script>

<template>
    <div class="overflow-hidden rounded-2xl border border-line bg-panel">
        <div class="relative aspect-[9/16] w-full bg-black">
            <iframe
                :src="item.embed"
                class="absolute inset-0 size-full"
                loading="lazy"
                allow="autoplay; encrypted-media; fullscreen; picture-in-picture"
                allowfullscreen
                frameborder="0"
                scrolling="no"
                :title="`${item.type} video ${item.id}`"
            ></iframe>
        </div>
        <a
            :href="item.url"
            target="_blank"
            rel="noopener"
            class="flex items-center justify-between px-4 py-3 text-sm text-zinc-400 transition hover:text-white"
        >
            <span class="flex min-w-0 items-center gap-2">
                <span class="size-2 shrink-0 rounded-full" :class="item.type === 'tiktok' ? 'bg-cyan-400' : 'bg-pink-500'"></span>
                {{ item.type === 'tiktok' ? 'TikTok' : 'Instagram' }}
                <span v-if="item.author" class="truncate text-zinc-600">{{ item.author }}</span>
            </span>
            <span class="inline-flex shrink-0 items-center gap-1">Open <ExternalIcon /></span>
        </a>
    </div>
</template>
