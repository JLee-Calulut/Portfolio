<script setup>
import { ref } from 'vue';
import { site } from '@/Data/site';
import PrimaryButton from '@/Components/Buttons/PrimaryButton.vue';
import OutlineButton from '@/Components/Buttons/OutlineButton.vue';
import AppIcon from '@/Components/UI/AppIcon.vue';

// If the portrait file is missing, fall back to a themed placeholder
// instead of showing a broken image.
const photoAvailable = ref(true);
</script>

<template>
    <section id="home" class="relative flex min-h-screen scroll-mt-16 items-center overflow-hidden lg:scroll-mt-0">
        <!-- Subtle background: dot grid + single orange glow -->
        <div class="bg-grid absolute inset-0 opacity-70" aria-hidden="true" />
        <div class="absolute -top-24 right-1/4 h-80 w-80 rounded-full bg-accent-500/10 blur-3xl" aria-hidden="true" />

        <div class="relative mx-auto grid w-full max-w-6xl gap-14 px-6 py-24 lg:grid-cols-[1.05fr_1fr] lg:items-center">
            <!-- Copy -->
            <div class="reveal">
                <div class="reveal inline-flex items-center gap-2 rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1.5">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-60" />
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-green-500" />
                    </span>
                    <span class="text-xs font-semibold text-green-300">{{ site.availability.label }}</span>
                </div>

                <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
                    Hi, I'm <span class="text-accent-500">John Lee Calulut</span>
                </h1>
                <p class="mt-4 text-xl font-semibold text-neutral-200">{{ site.role }}</p>
                <p class="mt-4 max-w-md leading-relaxed text-neutral-400">
                    I build modern, responsive and scalable web applications using
                    <span class="text-accent-400">Laravel</span>,
                    <span class="text-accent-400">Vue</span> and
                    <span class="text-accent-400">Tailwind CSS</span>.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <PrimaryButton href="#projects">View My Projects</PrimaryButton>
                    <OutlineButton href="#contact">Contact Me</OutlineButton>
                    <a
                        :href="site.resume.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl border border-ink-border bg-ink-soft px-6 py-3 text-sm font-semibold text-neutral-200 transition duration-500 hover:border-accent-500/60 hover:text-accent-400"
                    >
                        <AppIcon name="download" class="h-4 w-4" />
                        {{ site.resume.label }}
                    </a>
                </div>

                <ul class="mt-10 flex flex-wrap gap-2" aria-label="Core technologies">
                    <li
                        v-for="tech in site.technologies"
                        :key="tech"
                        class="rounded-lg border border-ink-border bg-ink-soft/80 px-3 py-1.5 font-mono text-xs text-neutral-300"
                    >
                        {{ tech }}
                    </li>
                </ul>
            </div>

            <!-- Portrait: transparent cutout, no frame or border -->
            <div class="reveal relative mx-auto w-full max-w-sm sm:max-w-md lg:max-w-lg">
                <!-- Soft ambient glow behind the cutout -->
                <div
                    class="pointer-events-none absolute inset-x-8 bottom-4 top-12 rounded-full bg-accent-500/15 blur-3xl"
                    aria-hidden="true"
                />

                <img
                    v-if="photoAvailable"
                    :src="site.photo.url"
                    :alt="site.photo.alt"
                    class="relative mx-auto block h-auto max-h-[45vh] w-auto max-w-full object-contain drop-shadow-[0_24px_50px_rgba(0,0,0,0.55)] [mask-image:linear-gradient(to_bottom,black_86%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_bottom,black_86%,transparent_100%)] sm:max-h-[60vh] lg:max-h-[72vh]"
                    loading="eager"
                    decoding="async"
                    @error="photoAvailable = false"
                />

                <!-- Placeholder shown until public/images/profile.png exists -->
                <div
                    v-else
                    class="relative mx-auto flex aspect-[3/4] max-h-[45vh] w-full max-w-xs flex-col items-center justify-center gap-4 sm:max-h-[60vh] lg:max-h-[72vh]"
                >
                    <div class="bg-grid absolute inset-0 opacity-40" aria-hidden="true" />
                    <span class="relative flex h-20 w-20 items-center justify-center rounded-full bg-accent-500/10 font-mono text-2xl font-bold text-accent-500">
                        JC
                    </span>
                    <p class="relative max-w-[17rem] text-center font-mono text-[11px] uppercase tracking-[0.2em] text-neutral-500">
                        Add a transparent PNG at public/images/profile.png
                    </p>
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <a
            href="#about"
            class="absolute bottom-6 left-1/2 -translate-x-1/2 text-neutral-500 transition hover:text-accent-500"
            aria-label="Scroll to the About section"
        >
            <AppIcon name="chevron-down" class="h-6 w-6 animate-bounce" />
        </a>
    </section>
</template>
