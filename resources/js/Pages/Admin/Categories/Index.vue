<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Components/Admin/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

defineProps({
    projectCategories: { type: Array, default: () => [] },
    skillCategories: { type: Array, default: () => [] },
});

function destroy(category) {
    if (confirm(`Delete category “${category.name}”? This cannot be undone.`)) {
        router.delete(`/admin/categories/${category.id}`);
    }
}
</script>

<template>
    <Head title="Categories" />

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="mt-3 text-3xl font-bold tracking-tight">Categories</h1>
            <p class="mt-3 text-neutral-400">The divisions that group projects and skills on your portfolio.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <Link href="/admin/categories/create?type=skill" class="rounded-xl border border-ink-border px-5 py-3 text-sm font-semibold text-neutral-300 transition hover:border-accent-500/50 hover:text-accent-400">
                New skill category
            </Link>
            <Link href="/admin/categories/create?type=project" class="rounded-xl bg-accent-500 px-5 py-3 text-sm font-semibold text-black transition hover:bg-accent-400">
                New project category
            </Link>
        </div>
    </div>

    <!-- Project categories -->
    <section class="mt-10">
        <h2 class="text-lg font-semibold text-white">Project categories</h2>
        <p class="mt-1 text-sm text-neutral-500">Each appears as its own section on the portfolio, e.g. “Full Stack”, “Computer Networks”.</p>

        <div class="mt-5 overflow-hidden rounded-2xl border border-ink-border bg-ink-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="border-b border-ink-border bg-ink-soft">
                        <tr>
                            <th class="px-6 py-4 font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Name</th>
                            <th class="px-6 py-4 font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Key</th>
                            <th class="px-6 py-4 font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Projects</th>
                            <th class="px-6 py-4 font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Order</th>
                            <th class="px-6 py-4 text-right font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-border">
                        <tr v-for="category in projectCategories" :key="category.id" class="transition hover:bg-white/[0.02]">
                            <td class="px-6 py-4 font-medium text-white">{{ category.name }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-neutral-400">{{ category.key }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-neutral-400">{{ category.project_count }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-neutral-400">{{ category.sort_order }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <Link :href="category.edit_url" class="rounded-lg border border-ink-border px-3 py-2 text-xs text-neutral-300 transition hover:border-accent-500/50 hover:text-accent-400">Edit</Link>
                                    <button
                                        type="button"
                                        :disabled="category.project_count > 0"
                                        :title="category.project_count > 0 ? 'Move or delete its projects first' : 'Delete category'"
                                        class="rounded-lg border px-3 py-2 text-xs transition disabled:cursor-not-allowed disabled:opacity-40"
                                        :class="category.project_count > 0 ? 'border-ink-border text-neutral-600' : 'border-ink-border text-neutral-300 hover:border-red-500/50 hover:text-red-400'"
                                        @click="destroy(category)"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="projectCategories.length === 0">
                            <td colspan="5" class="px-6 py-16 text-center font-mono text-sm text-neutral-500">No project categories yet. Click “New project category” to start one.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Skill categories -->
    <section class="mt-12">
        <h2 class="text-lg font-semibold text-white">Skill categories</h2>
        <p class="mt-1 text-sm text-neutral-500">Group skills in the tech stack, e.g. “Frontend”, “Backend”.</p>

        <div class="mt-5 overflow-hidden rounded-2xl border border-ink-border bg-ink-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="border-b border-ink-border bg-ink-soft">
                        <tr>
                            <th class="px-6 py-4 font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Name</th>
                            <th class="px-6 py-4 font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Key</th>
                            <th class="px-6 py-4 font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Skills</th>
                            <th class="px-6 py-4 font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Order</th>
                            <th class="px-6 py-4 text-right font-mono text-xs font-medium uppercase tracking-wide text-neutral-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-border">
                        <tr v-for="category in skillCategories" :key="category.id" class="transition hover:bg-white/[0.02]">
                            <td class="px-6 py-4 font-medium text-white">{{ category.name }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-neutral-400">{{ category.key }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-neutral-400">{{ category.skill_count }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-neutral-400">{{ category.sort_order }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <Link :href="category.edit_url" class="rounded-lg border border-ink-border px-3 py-2 text-xs text-neutral-300 transition hover:border-accent-500/50 hover:text-accent-400">Edit</Link>
                                    <button
                                        type="button"
                                        :disabled="category.skill_count > 0"
                                        :title="category.skill_count > 0 ? 'Move or delete its skills first' : 'Delete category'"
                                        class="rounded-lg border px-3 py-2 text-xs transition disabled:cursor-not-allowed disabled:opacity-40"
                                        :class="category.skill_count > 0 ? 'border-ink-border text-neutral-600' : 'border-ink-border text-neutral-300 hover:border-red-500/50 hover:text-red-400'"
                                        @click="destroy(category)"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="skillCategories.length === 0">
                            <td colspan="5" class="px-6 py-16 text-center font-mono text-sm text-neutral-500">No skill categories yet. Click “New skill category” to start one.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</template>
