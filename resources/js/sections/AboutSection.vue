<script setup>
import PhotoCredit from "../components/PhotoCredit.vue";
import BrandLogo from "../components/BrandLogo.vue";
import { asset } from "../base";

// Wording follows ASD-STE100 Simplified Technical English:
// short sentences, active voice, one idea per sentence.

// Short facts under the heading. Edit "text" to change them.
const facts = [
    {
        text: "Based in the Philippines",
        icon: ["M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z", "M12 12a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"],
    },
    {
        text: "Freelance Video Editor",
        icon: ["M4 8h16v11H4z", "M9 8V5h6v3"],
    },
    {
        text: "5+ Years Editing",
        icon: ["M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z", "M12 7v5l3 2"],
    },
];

const points = [
    "Montages, mostly cars and real estate.",
    "1M+ views across client projects.",
    "The hook lands in the first second.",
    "No slow parts. Every cut hits the beat.",
    "People watch to the end. That is the point.",
];

const skills = [
    "Hooks",
    "Viewer Retention",
    "Automotive",
    "Real Estate",
    "Montage",
    "Short-form Content",
];

const credentials = [
    { value: "1M+", label: "Views across client projects" },
    { value: "BS IT", label: "Student, University of Santo Tomas" },
    { value: "15+", label: "Short-form reels for creators" },
];

const creators = [
    {
        name: "DJ Perez",
        handle: "@djperezzz",
        text: "Short-form videos for TikTok and Instagram.",
    },
];

const software = [
    {
        logo: "capcut",
        name: "CapCut Pro",
        note: "Short-form edits, effects and captions.",
    },
    {
        logo: "premiere",
        name: "Adobe Premiere Pro",
        note: "Long-form edits, color and audio.",
    },
];
</script>

<template>
    <section
        id="about"
        class="scroll-mt-20 border-t border-line/70 bg-panel/30"
    >
        <div class="mx-auto max-w-6xl px-5 py-16 sm:py-24">
            <div
                class="grid items-start gap-10 lg:grid-cols-[1fr_1.1fr] lg:gap-14"
            >
                <figure class="relative mx-auto w-full max-w-md lg:max-w-none">
                    <img
                        :src="asset('/images/richard.jpg')"
                        alt="Richard Loquillano holds a camera at night in the city"
                        loading="lazy"
                        class="aspect-[4/5] w-full rounded-3xl object-cover object-[62%_center]"
                    />
                    <figcaption class="absolute bottom-4 left-4">
                        <PhotoCredit />
                    </figcaption>
                </figure>

                <div>
                    <p
                        class="text-sm font-semibold tracking-[0.2em] text-accent uppercase"
                    >
                        About Me
                    </p>
                    <h2
                        class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-5xl"
                    >
                        I just make people keep watching.
                    </h2>

                    <!-- Quick facts -->
                    <ul class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-sm text-zinc-300">
                        <li v-for="f in facts" :key="f.text" class="flex items-center gap-2">
                            <svg
                                class="size-4 shrink-0 text-accent"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path v-for="d in f.icon" :key="d" :d="d" />
                            </svg>
                            {{ f.text }}
                        </li>
                    </ul>

                    <ul
                        class="mt-6 space-y-3 text-base leading-relaxed text-zinc-400 sm:text-lg"
                    >
                        <li
                            v-for="p in points"
                            :key="p"
                            class="flex gap-3"
                        >
                            <span
                                class="mt-[0.6em] size-1.5 shrink-0 rounded-full bg-accent"
                            ></span>
                            <span>{{ p }}</span>
                        </li>
                    </ul>

                    <ul class="mt-6 flex flex-wrap gap-2">
                        <li
                            v-for="s in skills"
                            :key="s"
                            class="rounded-full border border-line bg-panel px-3 py-1.5 text-sm text-zinc-300"
                        >
                            {{ s }}
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Credentials -->
            <h3 class="mt-16 font-display text-2xl font-bold text-white">
                Credentials
            </h3>
            <div class="mt-5 grid grid-cols-3 gap-2.5 sm:gap-4">
                <div
                    v-for="c in credentials"
                    :key="c.label"
                    class="rounded-2xl border border-line bg-panel p-3.5 sm:p-6"
                >
                    <p
                        class="font-display text-2xl font-bold text-white sm:text-4xl"
                    >
                        {{ c.value }}
                    </p>
                    <p
                        class="mt-1 text-xs leading-snug text-zinc-500 sm:text-sm"
                    >
                        {{ c.label }}
                    </p>
                </div>
            </div>

            <div class="mt-16 grid gap-12 lg:grid-cols-2 lg:gap-8">
                <!-- Creators -->
                <div>
                    <h3 class="font-display text-2xl font-bold text-white">
                        Creators I Worked With
                    </h3>
                    <div
                        v-for="c in creators"
                        :key="c.handle"
                        class="mt-5 flex items-center gap-4 rounded-2xl border border-line bg-panel p-5"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-accent to-amber-400 font-display text-lg font-bold text-white"
                        >
                            {{
                                c.name
                                    .split(" ")
                                    .map((w) => w[0])
                                    .join("")
                            }}
                        </span>
                        <span class="min-w-0 flex-1">
                            <span
                                class="block font-display text-lg font-semibold text-white"
                                >{{ c.name }}</span
                            >
                            <span class="block text-sm text-zinc-500"
                                >{{ c.handle }}, {{ c.text }}</span
                            >
                        </span>
                    </div>
                </div>

                <!-- Software -->
                <div>
                    <h3 class="font-display text-2xl font-bold text-white">
                        Software
                    </h3>
                    <div class="mt-5 grid gap-4">
                        <div
                            v-for="s in software"
                            :key="s.name"
                            class="flex items-center gap-4 rounded-2xl border border-line bg-panel p-5"
                        >
                            <BrandLogo :name="s.logo" />
                            <div>
                                <p
                                    class="font-display text-lg font-semibold text-white"
                                >
                                    {{ s.name }}
                                </p>
                                <p class="text-sm text-zinc-500">
                                    {{ s.note }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
