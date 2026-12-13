<script setup>
import PhotoCredit from '../components/PhotoCredit.vue';
import { asset } from '../base';

const stats = [
    { value: '1M+', label: 'views generated across client projects' },
    { value: 'Cars', label: 'and real estate — my two specialties' },
    { value: 'PH', label: 'based, working with clients anywhere' },
];

const services = [
    { title: 'Car Edits', text: 'Fast-cut, beat-synced montages with speed ramps, sound design and punchy color that make every car look like a poster.' },
    { title: 'Real Estate Videos', text: 'Smooth property walkthroughs and listing reels — clean pacing, bright natural grading and on-screen details buyers care about.' },
    { title: 'Montages & Highlights', text: 'Events, trips, teams and personal projects cut into a story with rhythm, transitions and music that fit the mood.' },
    { title: 'Short-form Content', text: 'Vertical reels for TikTok, Instagram and Facebook built to hook in the first second and keep people watching.' },
];

const process = [
    ['Brief', 'You send the footage, references and the vibe you want.'],
    ['First cut', 'I build the edit — pacing, music, transitions, text.'],
    ['Revisions', 'We refine together until it feels right.'],
    ['Delivery', 'Final export in the formats and aspect ratios you need.'],
];

const software = [
    { name: 'CapCut Pro', note: 'Fast short-form edits, effects & auto-captions' },
    { name: 'Adobe Premiere Pro', note: 'Long-form editing, color & audio finishing' },
];
</script>

<template>
    <div class="mx-auto max-w-6xl px-5 pt-16 pb-24 sm:pt-24">
        <!-- Intro -->
        <section class="grid items-center gap-12 lg:grid-cols-2">
            <figure class="relative order-2 lg:order-1">
                <img
                    :src="asset('/images/richard.jpg')"
                    alt="Richard Loquillano holding a camera at night in the city"
                    class="aspect-[4/5] w-full rounded-3xl object-cover object-[62%_center]"
                />
                <figcaption class="absolute bottom-4 left-4"><PhotoCredit /></figcaption>
            </figure>

            <div class="order-1 lg:order-2">
                <p class="text-sm font-semibold tracking-[0.2em] text-accent uppercase">About me</p>
                <h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Hi, I'm Richard Loquillano.
                </h1>
                <div class="mt-6 space-y-4 text-lg leading-relaxed text-zinc-400">
                    <p>
                        I'm a <span class="text-zinc-200">BS Information Technology student at the University of Santo Tomas</span>
                        and a video editor based in the Philippines.
                    </p>
                    <p>
                        I edit different kinds of videos, but I specialize in <span class="text-zinc-200">montages</span> —
                        especially <span class="text-zinc-200">car edits</span> and <span class="text-zinc-200">real estate videos</span>.
                        My work has generated <span class="text-zinc-200">over 1 million views</span> across client projects.
                    </p>
                    <p>
                        My IT background shapes how I work: organized files, fast turnarounds, and an eye for the small technical
                        details — clean exports, the right formats for each platform, and audio that's mixed properly. I care about
                        rhythm and timing, so every cut lands on the beat and every second earns its place.
                    </p>
                </div>
                <RouterLink to="/contact" class="mt-8 inline-block rounded-full bg-accent px-6 py-3 text-sm font-semibold text-white transition hover:bg-accent-soft">
                    Work with me →
                </RouterLink>
            </div>
        </section>

        <!-- Stats -->
        <section class="mt-20 grid gap-4 sm:grid-cols-3">
            <div v-for="s in stats" :key="s.value" class="rounded-2xl border border-line bg-panel p-6">
                <p class="font-display text-4xl font-bold text-white">{{ s.value }}</p>
                <p class="mt-1 text-sm text-zinc-500">{{ s.label }}</p>
            </div>
        </section>

        <!-- Services -->
        <section class="mt-20">
            <h2 class="font-display text-3xl font-bold text-white">What I edit</h2>
            <div class="mt-8 grid gap-5 sm:grid-cols-2">
                <div v-for="(s, i) in services" :key="s.title" class="group rounded-2xl border border-line bg-panel p-6 transition hover:border-accent/50">
                    <p class="font-display text-sm text-accent">0{{ i + 1 }}</p>
                    <h3 class="mt-2 font-display text-xl font-semibold text-white">{{ s.title }}</h3>
                    <p class="mt-2 text-zinc-400">{{ s.text }}</p>
                </div>
            </div>
        </section>

        <!-- Software -->
        <section class="mt-20">
            <h2 class="font-display text-3xl font-bold text-white">Software</h2>
            <div class="mt-8 grid gap-5 sm:grid-cols-2">
                <div v-for="s in software" :key="s.name" class="flex items-center gap-4 rounded-2xl border border-line bg-panel p-6">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-white/5 font-display text-lg font-bold text-white">
                        {{ s.name.split(' ').map((w) => w[0]).join('').slice(0, 2) }}
                    </span>
                    <div>
                        <p class="font-display text-lg font-semibold text-white">{{ s.name }}</p>
                        <p class="text-sm text-zinc-500">{{ s.note }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Process -->
        <section class="mt-20">
            <h2 class="font-display text-3xl font-bold text-white">How we'll work</h2>
            <ol class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <li v-for="([t, d], i) in process" :key="t" class="border-t-2 border-line pt-4">
                    <p class="font-display text-sm text-zinc-500">Step {{ i + 1 }}</p>
                    <p class="mt-1 font-display text-lg font-semibold text-white">{{ t }}</p>
                    <p class="mt-1 text-sm text-zinc-400">{{ d }}</p>
                </li>
            </ol>
        </section>
    </div>
</template>
