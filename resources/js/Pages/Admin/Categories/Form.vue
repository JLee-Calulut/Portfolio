<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Components/Admin/AdminLayout.vue';
import Field from '@/Components/Admin/Field.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    category: { type: Object, default: null },
    types: { type: Array, default: () => [] },
    defaultType: { type: String, default: 'project' },
    nextSortOrder: { type: Number, default: 0 },
});

const isEdit = !!props.category;

const form = useForm({
    type: props.category?.type ?? props.defaultType,
    name: props.category?.name ?? '',
    sort_order: props.category?.sort_order ?? props.nextSortOrder,
});

function submit() {
    if (isEdit) {
        form.put(`/admin/categories/${props.category.id}`);
    } else {
        form.post('/admin/categories');
    }
}
</script>

<template>
    <Head :title="isEdit ? 'Edit Category' : 'New Category'" />

    <div class="max-w-3xl">
        <h1 class="mt-3 text-3xl font-bold tracking-tight">{{ isEdit ? 'Edit category' : 'New category' }}</h1>
        <p class="mt-3 text-neutral-400">A category becomes a section header on the portfolio for its projects or skills.</p>

        <form class="mt-10 space-y-8 rounded-2xl border border-ink-border bg-ink-card p-8" @submit.prevent="submit">
            <div class="space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <Field label="Type" :error="form.errors.type">
                        <select v-model="form.type" :disabled="isEdit" class="w-full rounded-xl border border-ink-border bg-ink px-4 py-3 text-white transition focus:border-accent-500 focus:outline-none focus:ring-2 focus:ring-accent-500/30 disabled:cursor-not-allowed disabled:opacity-60">
                            <option v-for="type in types" :key="type" :value="type">{{ type }}</option>
                        </select>
                    </Field>
                    <Field label="Sort order" :error="form.errors.sort_order">
                        <input v-model.number="form.sort_order" type="number" min="0" class="w-full rounded-xl border border-ink-border bg-ink px-4 py-3 font-mono text-sm text-white transition focus:border-accent-500 focus:outline-none focus:ring-2 focus:ring-accent-500/30" />
                    </Field>
                </div>

                <div v-if="isEdit" class="rounded-xl border border-ink-border bg-ink px-4 py-3 font-mono text-xs text-neutral-400">
                    Section key: {{ category.key }}<span v-if="form.name !== category.name" class="ml-3 text-accent-400">(will update when you save)</span>
                </div>

                <Field label="Name" hint="Example: Full Stack, Computer Networks, Frontend." :error="form.errors.name">
                    <input v-model="form.name" type="text" required class="w-full rounded-xl border border-ink-border bg-ink px-4 py-3 text-white placeholder-neutral-600 transition focus:border-accent-500 focus:outline-none focus:ring-2 focus:ring-accent-500/30" placeholder="Full Stack" />
                </Field>
            </div>

            <div class="flex items-center gap-3 border-t border-ink-border pt-6">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-xl bg-accent-500 px-6 py-3 text-sm font-semibold text-black transition hover:bg-accent-400 disabled:opacity-60"
                >
                    {{ form.processing ? 'Saving…' : (isEdit ? 'Save changes' : 'Create category') }}
                </button>
                <Link href="/admin/categories" class="rounded-xl border border-ink-border px-6 py-3 text-sm text-neutral-300 transition hover:border-accent-500/50 hover:text-accent-400">Cancel</Link>
            </div>
        </form>
    </div>
</template>
