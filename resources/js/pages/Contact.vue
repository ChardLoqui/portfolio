<script setup>
import { ref } from 'vue';

const email = 'almonterichardaaron@gmail.com';
const copied = ref(false);

async function copyEmail() {
    await navigator.clipboard.writeText(email);
    copied.value = true;
    setTimeout(() => (copied.value = false), 1800);
}
</script>

<template>
    <div class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-32 left-1/2 h-[420px] w-[760px] -translate-x-1/2 rounded-full bg-accent/15 blur-3xl"></div>

        <div class="relative mx-auto max-w-3xl px-5 pt-16 pb-24 text-center sm:pt-24">
            <p class="text-sm font-semibold tracking-[0.2em] text-accent uppercase">Contact</p>
            <h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-white sm:text-6xl">Got footage? Let's make it hit.</h1>
            <p class="mx-auto mt-5 max-w-xl text-lg text-zinc-400">
                Car edits, real estate tours, montages or reels — send me a message with your project and I'll get back to you.
            </p>

            <div class="mt-12 grid gap-5 text-left sm:grid-cols-2">
                <a
                    href="https://www.facebook.com/chard.loquii/"
                    target="_blank"
                    rel="noopener"
                    class="group rounded-2xl border border-line bg-panel p-6 transition hover:border-[#1877f2]/60"
                >
                    <span class="flex size-12 items-center justify-center rounded-xl bg-[#1877f2]/15 text-[#1877f2]">
                        <svg class="size-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M24 12.07C24 5.41 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.5c-1.5 0-1.96.93-1.96 1.89v2.26h3.32l-.53 3.5h-2.8V24C19.62 23.1 24 18.1 24 12.07" />
                        </svg>
                    </span>
                    <p class="mt-5 text-sm text-zinc-500">Facebook</p>
                    <p class="font-display text-xl font-semibold text-white">Richard Loquillano</p>
                    <p class="mt-4 text-sm text-zinc-400 group-hover:text-white">Message me on Facebook ↗</p>
                </a>

                <div class="group rounded-2xl border border-line bg-panel p-6 transition hover:border-accent/60">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-accent/15 text-accent">
                        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" />
                        </svg>
                    </span>
                    <p class="mt-5 text-sm text-zinc-500">Gmail</p>
                    <p class="font-display text-lg font-semibold break-all text-white">{{ email }}</p>
                    <div class="mt-4 flex gap-4 text-sm">
                        <a :href="`mailto:${email}?subject=Video%20editing%20project`" class="text-zinc-400 hover:text-white">Send an email ↗</a>
                        <button class="text-zinc-400 hover:text-white" @click="copyEmail">{{ copied ? 'Copied ✓' : 'Copy' }}</button>
                    </div>
                </div>
            </div>

            <p class="mt-10 text-sm text-zinc-500">Based in the Philippines · Open to local and international clients</p>
        </div>
    </div>
</template>
