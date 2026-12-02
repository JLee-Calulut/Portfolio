<script setup>
import SectionTitle from '@/Components/UI/SectionTitle.vue';
import SkillCard from '@/Components/Cards/SkillCard.vue';

// `skillGroups` comes from PortfolioController, grouped and ordered by the
// categories defined in the admin panel.
defineProps({
    skillGroups: { type: Array, default: () => [] },
});
</script>

<template>
    <section id="skills" class="scroll-mt-16 border-t border-ink-border bg-ink-soft/40 lg:scroll-mt-0">
        <div class="mx-auto max-w-6xl px-6 py-24">
            <SectionTitle
                title="Tech stack"
                description="The technologies I build with every day — grouped by category."
            />

            <div v-if="skillGroups.length" class="mt-14 space-y-14">
                <div v-for="group in skillGroups" :key="group.key">
                    <h3 class="reveal mb-6 flex items-center gap-3 font-mono text-sm text-accent-500">
                        <span class="h-px w-8 bg-accent-500/50" aria-hidden="true" />
                        {{ group.name }}
                    </h3>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <SkillCard v-for="skill in group.items" :key="skill.id" :skill="skill" />
                    </div>
                </div>
            </div>

            <p v-else class="reveal mt-14 rounded-2xl border border-dashed border-ink-border p-8 text-center text-sm text-neutral-500">
                Skills are being put together — check back soon.
            </p>
        </div>
    </section>
</template>
