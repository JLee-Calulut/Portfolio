<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Components/Layout/AppLayout.vue';
import SectionTitle from '@/Components/UI/SectionTitle.vue';
import AppIcon from '@/Components/UI/AppIcon.vue';

const props = defineProps({
    project: { type: Object, required: true },
    moreProjects: { type: Array, default: () => [] },
});

// Case study body is a plain-text narrative; paragraphs are separated by
// blank lines and `highlights` are short proof points rendered as cards.
const paragraphs = computed(() =>
    (props.project.case_study ?? '')
        .split(/\n\s*\n/)
        .map((block) => block.trim())
        .filter(Boolean),
);

const isInternalDemo = computed(() => !!props.project.demo_url?.startsWith('/'));

// Absolute URLs for the social cards: the page URL and the thumbnail
// (falling back to the site's branded OG image when a project has none).
const pageUrl = computed(() => window.location.href);
const ogImage = computed(() =>
    props.project.thumbnail
        ? new URL(props.project.thumbnail, window.location.origin).toString()
        : new URL('/images/og-image.png', window.location.origin).toString(),
);
</script>

<template>
    <Head :title="project.title">
        <meta name="description" :content="project.description" head-key="description">

        <link rel="canonical" :href="pageUrl" head-key="canonical">

        <meta property="og:type" content="article" head-key="og:type">
        <meta property="og:title" :content="project.title" head-key="og:title">
        <meta property="og:description" :content="project.description" head-key="og:description">
        <meta property="og:image" :content="ogImage" head-key="og:image">
        <meta property="og:image:alt" :content="`${project.title} screenshot`" head-key="og:image:alt">
        <meta property="og:url" :content="pageUrl" head-key="og:url">

        <meta name="twitter:title" :content="project.title" head-key="twitter:title">
        <meta name="twitter:description" :content="project.description" head-key="twitter:description">
        <meta name="twitter:image" :content="ogImage" head-key="twitter:image">
    </Head>

    <AppLayout>
        <section class="relative overflow-hidden">
            <div class="bg-grid absolute inset-0 opacity-60" aria-hidden="true" />
            <div class="absolute -top-24 right-1/4 h-80 w-80 rounded-full bg-accent-500/10 blur-3xl" aria-hidden="true" />

            <div class="relative mx-auto max-w-4xl px-6 py-16 lg:py-24">
                <!-- Breadcrumb -->
                <Link
                    href="/#projects"
                    class="inline-flex items-center gap-2 font-mono text-sm text-neutral-500 transition hover:text-accent-400"
                >
                    <AppIcon name="arrow-right" class="h-4 w-4 rotate-180" />
                    Back to projects
                </Link>

                <!-- Heading -->
                <div class="reveal mt-8">
                    <p class="font-mono text-sm text-accent-400">{{ project.category }}</p>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-5xl">{{ project.title }}</h1>
                    <p class="mt-5 max-w-2xl text-lg leading-relaxed text-neutral-300">{{ project.description }}</p>

                    <ul v-if="project.tech_stack?.length" class="mt-6 flex flex-wrap gap-2" aria-label="Technologies used">
                        <li
                            v-for="tech in project.tech_stack"
                            :key="tech"
                            class="rounded-lg border border-ink-border bg-ink-soft px-3 py-1.5 font-mono text-xs text-accent-400"
                        >
                            {{ tech }}
                        </li>
                    </ul>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a
                            v-if="project.github_url"
                            :href="project.github_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl bg-accent-500 px-6 py-3 text-sm font-semibold text-black transition hover:bg-accent-400"
                        >
                            <AppIcon name="github" class="h-4 w-4" /> View on GitHub
                        </a>
                        <Link
                            v-if="isInternalDemo"
                            :href="project.demo_url"
                            class="inline-flex items-center gap-2 rounded-xl border border-ink-border bg-ink-soft px-6 py-3 text-sm font-semibold text-neutral-200 transition hover:border-accent-500/60 hover:text-accent-400"
                        >
                            <AppIcon name="external" class="h-4 w-4" /> Try it live
                        </Link>
                        <a
                            v-else-if="project.demo_url"
                            :href="project.demo_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl border border-ink-border bg-ink-soft px-6 py-3 text-sm font-semibold text-neutral-200 transition hover:border-accent-500/60 hover:text-accent-400"
                        >
                            <AppIcon name="external" class="h-4 w-4" /> Live demo
                        </a>
                    </div>
                </div>

                <!-- Thumbnail -->
                <div v-if="project.thumbnail" class="reveal relative mt-12 overflow-hidden rounded-2xl border border-ink-border">
                    <img
                        :src="project.thumbnail"
                        :alt="`${project.title} screenshot`"
                        class="w-full object-cover"
                    >
                </div>

                <!-- Case study -->
                <div v-if="paragraphs.length" class="mt-16">
                    <SectionTitle
                        title="Case study"
                        description="Why I built it and how it works under the hood."
                    />

                    <div class="reveal mt-8 space-y-5 leading-relaxed text-neutral-300">
                        <p v-for="(paragraph, index) in paragraphs" :key="index">{{ paragraph }}</p>
                    </div>

                    <dl v-if="project.highlights?.length" class="mt-10 grid gap-4 sm:grid-cols-2">
                        <div
                            v-for="(highlight, index) in project.highlights"
                            :key="index"
                            class="flex items-start gap-3 rounded-2xl border border-ink-border bg-ink-card p-5"
                        >
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-accent-500/10 text-accent-500">
                                <AppIcon name="check" class="h-4 w-4" />
                            </span>
                            <dd class="text-sm leading-relaxed text-neutral-300">{{ highlight }}</dd>
                        </div>
                    </dl>
                </div>

                <p v-else class="reveal mt-16 rounded-2xl border border-dashed border-ink-border p-8 text-center text-sm text-neutral-500">
                    A full write-up for this project is on its way — check back soon.
                </p>
            </div>
        </section>

        <!-- More projects -->
        <section v-if="moreProjects.length" class="border-t border-ink-border bg-ink-soft/40">
            <div class="mx-auto max-w-6xl px-6 py-20">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <SectionTitle title="More work" />
                    <Link href="/#projects" class="font-mono text-sm text-neutral-500 transition hover:text-accent-400">view all →</Link>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <Link
                        v-for="item in moreProjects"
                        :key="item.id"
                        :href="item.url"
                        class="reveal group flex flex-col overflow-hidden rounded-2xl border border-ink-border bg-ink-card transition duration-500 hover:-translate-y-1 hover:border-accent-500/50"
                    >
                        <div class="relative h-36 overflow-hidden border-b border-ink-border">
                            <div class="bg-grid absolute inset-0 opacity-60" aria-hidden="true" />
                            <img
                                v-if="item.thumbnail"
                                :src="item.thumbnail"
                                :alt="`${item.title} screenshot`"
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-5">
                            <p class="font-mono text-xs text-accent-400">{{ item.category }}</p>
                            <h3 class="font-semibold text-white">{{ item.title }}</h3>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Closing CTA -->
        <section class="border-t border-ink-border">
            <div class="mx-auto max-w-4xl px-6 py-20 text-center">
                <h2 class="reveal text-2xl font-bold text-white sm:text-3xl">Like what you see?</h2>
                <p class="reveal mt-4 text-neutral-400">Let's build something together — my inbox is open.</p>
                <Link
                    href="/#contact"
                    class="reveal mt-8 inline-flex items-center gap-2 rounded-xl bg-accent-500 px-7 py-3.5 text-sm font-semibold text-black transition hover:bg-accent-400"
                >
                    Get in touch <AppIcon name="arrow-right" class="h-4 w-4" />
                </Link>
            </div>
        </section>
    </AppLayout>
</template>
