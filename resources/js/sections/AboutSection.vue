<script setup>
import PhotoCredit from "../components/PhotoCredit.vue";
import BrandLogo from "../components/BrandLogo.vue";
import ExternalIcon from "../components/ExternalIcon.vue";
import { asset } from "../base";

// Wording follows ASD-STE100 Simplified Technical English:
// short sentences, active voice, one idea per sentence.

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
        url: "https://www.tiktok.com/@djperezzz",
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
                        I make videos that people watch to the end.
                    </h2>
                    <div
                        class="mt-6 space-y-4 text-base leading-relaxed text-zinc-400 sm:text-lg"
                    >
                        <p>
                            I edit many types of videos. My specialty is
                            montages, mainly automotive and real estate videos.
                            My edits have more than 1 million views across
                            client projects.
                        </p>
                        <p>
                            I start each video with a strong hook. The hook
                            stops the scroll in the first seconds. Then I edit
                            for viewer retention. I cut slow parts, match each
                            cut to the music and keep the pace high.
                        </p>
                    </div>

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
                    <a
                        v-for="c in creators"
                        :key="c.handle"
                        :href="c.url"
                        target="_blank"
                        rel="noopener"
                        class="group mt-5 flex items-center gap-4 rounded-2xl border border-line bg-panel p-5 transition hover:border-accent/50"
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
                        <span class="text-zinc-500 group-hover:text-white"
                            ><ExternalIcon
                        /></span>
                    </a>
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
