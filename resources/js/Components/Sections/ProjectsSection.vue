<script setup>
import { Link } from '@inertiajs/vue3';
import SectionTitle from '@/Components/UI/SectionTitle.vue';
import ProjectCard from '@/Components/Cards/ProjectCard.vue';
import AppIcon from '@/Components/UI/AppIcon.vue';

// Projects arrive grouped by category (e.g. Full Stack, Computer Networks),
// and each group renders under its own header.
defineProps({
    projectGroups: { type: Array, default: () => [] },
});
</script>

<template>
    <section id="projects" class="scroll-mt-16 border-t border-ink-border bg-ink-soft/40 lg:scroll-mt-0">
        <div class="mx-auto max-w-6xl px-6 py-24">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <SectionTitle
                    title="Selected work"
                    description="A few things I've designed and built. More in the works."
                />
            </div>

            <div v-if="projectGroups.length" class="mt-14 space-y-14">
                <!-- One header + grid per project category -->
                <div v-for="group in projectGroups" :key="group.key">
                    <h3 class="reveal mb-6 flex items-center gap-3 font-mono text-sm text-accent-500">
                        <span class="h-px w-8 bg-accent-500/50" aria-hidden="true" />
                        {{ group.name }}
                    </h3>
                    <div class="grid gap-6 md:grid-cols-2">
                        <ProjectCard v-for="project in group.items" :key="project.id" :project="project" />
                    </div>
                </div>
            </div>

            <!-- Friendly empty state instead of a broken section -->
            <p v-else class="reveal mt-14 rounded-2xl border border-dashed border-ink-border p-8 text-center text-sm text-neutral-500">
                Projects are being prepared — check back soon.
            </p>
        </div>
    </section>
</template>
