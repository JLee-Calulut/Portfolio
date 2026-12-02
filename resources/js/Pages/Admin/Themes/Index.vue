<script setup>
import { computed, onMounted, onUnmounted, reactive, ref, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Components/Admin/AdminLayout.vue';
import Field from '@/Components/Admin/Field.vue';
import {
    deriveAccentShades,
    deriveSurfaces,
    normalizeHex,
    applyThemeToDocument,
} from '@/Utils/color';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    themes: { type: Array, default: () => [] },
    activeThemeId: { type: Number, default: null },
});

const activeTheme = computed(() => props.themes.find((t) => t.is_active) ?? null);

// ---- Editor state ---------------------------------------------------------
const palette = reactive({
    accent_300: '#fdba74',
    accent_400: '#fb923c',
    accent_500: '#f97316',
    accent_600: '#ea580c',
    ink: '#050505',
    ink_soft: '#111111',
    ink_card: '#171717',
    ink_border: '#262626',
});

const name = ref('');
const editingId = ref(null); // id of a custom theme currently being edited
const isDirty = ref(false);
const showAdvanced = ref(false);

// True only during a programmatic palette load, so those mutations don't
// count as a user edit in the watcher below.
let muted = false;

function paletteFrom(theme) {
    return {
        accent_300: theme?.colors?.accent_300 ?? palette.accent_300,
        accent_400: theme?.colors?.accent_400 ?? palette.accent_400,
        accent_500: theme?.colors?.accent_500 ?? palette.accent_500,
        accent_600: theme?.colors?.accent_600 ?? palette.accent_600,
        ink: theme?.colors?.ink ?? palette.ink,
        ink_soft: theme?.colors?.ink_soft ?? palette.ink_soft,
        ink_card: theme?.colors?.ink_card ?? palette.ink_card,
        ink_border: theme?.colors?.ink_border ?? palette.ink_border,
    };
}

/**
 * Load a full palette into the editor without treating it as a user edit.
 * `dirty` controls whether the "Reset preview" action is offered.
 */
function loadPalette(colors, newName, editId, dirty) {
    muted = true;
    Object.assign(palette, colors);
    name.value = newName;
    editingId.value = editId;
    muted = false;
    isDirty.value = dirty;
    preview();
}

function applyPreset(theme) {
    loadPalette(paletteFrom(theme), theme.name, null, true);
}

function editTheme(theme) {
    loadPalette(paletteFrom(theme), theme.name, theme.id, true);
}

function resetToActive() {
    const active = activeTheme.value;
    if (active) {
        loadPalette(paletteFrom(active), active.name, active.is_preset ? null : active.id, false);
    }
}

// ---- Live preview: theme the whole admin shell as you edit ----------------
function preview() {
    applyThemeToDocument({ ...palette });
}

// Restore the saved active theme when leaving so an unsaved preview never
// lingers across page navigations.
function restoreActive() {
    const active = activeTheme.value;
    if (active) applyThemeToDocument(paletteFrom(active));
}

onMounted(() => {
    const active = activeTheme.value;
    loadPalette(
        active ? paletteFrom(active) : { ...palette },
        active ? active.name : 'My theme',
        active && !active.is_preset ? active.id : null,
        false,
    );
});
onUnmounted(restoreActive);

// User edits (accent/background setters, advanced inputs) flow through here.
watch(palette, () => {
    if (muted) return;
    isDirty.value = true;
    preview();
}, { flush: 'sync' });

// ---- Accent / background helpers ------------------------------------------
function setAccent(hex) {
    Object.assign(palette, deriveAccentShades(hex));
    preview();
}

function setBackground(hex) {
    palette.ink = normalizeHex(hex);
    Object.assign(palette, deriveSurfaces(hex));
    preview();
}

// Dark background swatches offered as quick picks.
const backgroundSwatches = [
    { label: 'Charcoal', hex: '#050505' },
    { label: 'Black', hex: '#000000' },
    { label: 'Navy', hex: '#020617' },
    { label: 'Midnight', hex: '#050a18' },
    { label: 'Forest', hex: '#02130c' },
    { label: 'Plum', hex: '#0b0716' },
    { label: 'Wine', hex: '#100404' },
    { label: 'Bronze', hex: '#0d0702' },
];

// Order colors so the advanced grid reads naturally (accent scale first).
const colorGroup = {
    accent: [
        { key: 'accent_500', label: 'Accent', hint: 'Primary accent (base)' },
        { key: 'accent_400', label: 'Accent · hover', hint: 'Lighter accent' },
        { key: 'accent_300', label: 'Accent · light', hint: 'Soft highlights' },
        { key: 'accent_600', label: 'Accent · dark', hint: 'Pressed / strong' },
    ],
    surfaces: [
        { key: 'ink', label: 'Background', hint: 'Page background' },
        { key: 'ink_soft', label: 'Soft', hint: 'Sidebar / headers' },
        { key: 'ink_card', label: 'Card', hint: 'Cards & panels' },
        { key: 'ink_border', label: 'Border', hint: 'Edges & dividers' },
    ],
};

// ---- Save ---------------------------------------------------------------
const form = useForm({
    name: '',
    is_active: true,
    accent_300: '',
    accent_400: '',
    accent_500: '',
    accent_600: '',
    ink: '',
    ink_soft: '',
    ink_card: '',
    ink_border: '',
});

function submit() {
    form.name = name.value.trim();
    form.is_active = true;
    form.accent_300 = palette.accent_300;
    form.accent_400 = palette.accent_400;
    form.accent_500 = palette.accent_500;
    form.accent_600 = palette.accent_600;
    form.ink = palette.ink;
    form.ink_soft = palette.ink_soft;
    form.ink_card = palette.ink_card;
    form.ink_border = palette.ink_border;

    if (editingId.value) {
        form.put(`/admin/themes/${editingId.value}`);
    } else {
        form.post('/admin/themes');
    }
}

function activate(theme) {
    router.post(`/admin/themes/${theme.id}/activate`);
}

function destroy(theme) {
    if (confirm(`Delete theme “${theme.name}”?`)) {
        router.delete(`/admin/themes/${theme.id}`);
    }
}
</script>

<template>
    <Head title="Theme" />

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="mt-3 text-3xl font-bold tracking-tight">Theme</h1>
            <p class="mt-3 text-neutral-400">
                Customize the portfolio&rsquo;s color combination. Changes below preview live
                {{ activeTheme ? `— “${activeTheme.name}” is currently active.` : '' }}
            </p>
        </div>
        <button v-if="isDirty" type="button" class="rounded-xl border border-ink-border px-4 py-2.5 text-sm text-neutral-300 transition hover:border-accent-500/50 hover:text-accent-400" @click="resetToActive">
            Reset preview
        </button>
    </div>

    <form class="mt-10 space-y-10" @submit.prevent="submit">
        <!-- Live preview -->
        <section class="overflow-hidden rounded-2xl border border-ink-border bg-ink-card" aria-label="Live preview">
            <div class="flex items-center justify-between border-b border-ink-border px-6 py-4">
                <p class="font-mono text-xs uppercase tracking-wide text-neutral-500">Live preview</p>
                <span class="font-mono text-xs" :style="{ color: palette.accent_400 }">portfolio.theme</span>
            </div>

            <div class="relative px-6 py-10 sm:px-10" :style="{ background: palette.ink, backgroundImage: `radial-gradient(circle, ${palette.accent_500}1f 1px, transparent 1px)`, backgroundSize: '28px 28px' }">
                <p class="font-mono text-xs" :style="{ color: palette.accent_400 }">hello@johncalulut.dev</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-white">
                    Hi, I&rsquo;m <span :style="{ color: palette.accent_500 }">John Lee Calulut</span>
                </h2>
                <p class="mt-2 max-w-sm text-sm leading-relaxed text-neutral-400">
                    This is how your portfolio&rsquo;s color combination looks with the current palette.
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center rounded-xl px-5 py-2.5 text-sm font-semibold" :style="{ background: palette.accent_500, color: palette.ink }">
                        View projects
                    </span>
                    <span class="inline-flex items-center rounded-xl border px-5 py-2.5 text-sm font-semibold" :style="{ borderColor: palette.ink_border, background: palette.ink_soft, color: palette.accent_400 }">
                        Contact me
                    </span>
                </div>
                <div class="mt-8 grid grid-cols-3 gap-3 sm:max-w-md" aria-hidden="true">
                    <div v-for="n in 3" :key="n" class="rounded-xl border p-4" :style="{ borderColor: palette.ink_border, background: palette.ink_card }">
                        <div class="h-2 w-2 rounded-full" :style="{ background: palette.accent_500 }" />
                        <div class="mt-3 h-2 w-3/4 rounded" :style="{ background: palette.ink_border }" />
                    </div>
                </div>
            </div>

            <!-- Swatch legend -->
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-ink-border px-6 py-4 font-mono text-xs text-neutral-400">
                <span v-for="item in [...colorGroup.accent, ...colorGroup.surfaces]" :key="item.key" class="inline-flex items-center gap-2">
                    <span class="h-3 w-3 rounded border border-white/10" :style="{ background: palette[item.key] }" />
                    {{ item.label }}
                </span>
            </div>
        </section>

        <!-- Presets -->
        <section aria-label="Preset themes">
            <h2 class="text-lg font-semibold">Preset themes</h2>
            <p class="mt-1 text-sm text-neutral-500">One click loads a palette into the editor; “Save” stores it as your own theme.</p>
            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                <button
                    v-for="theme in themes.filter((t) => t.is_preset)"
                    :key="theme.id"
                    type="button"
                    class="group relative rounded-2xl border p-4 text-left transition hover:-translate-y-0.5"
                    :class="theme.is_active ? 'border-accent-500/60 bg-accent-500/5' : 'border-ink-border bg-ink-card hover:border-accent-500/50'"
                    @click="applyPreset(theme)"
                >
                    <span class="flex -space-x-1">
                        <span v-for="key in ['accent_500', 'accent_400', 'ink', 'ink_card']" :key="key" class="h-6 w-6 rounded-full border border-white/10" :style="{ background: theme.colors[key] }" />
                    </span>
                    <span class="mt-3 block text-sm font-semibold">{{ theme.name }}</span>
                    <span class="mt-0.5 block text-xs text-neutral-500">
                        {{ theme.is_active ? 'Active now' : 'Click to load' }}
                    </span>
                    <span
                        v-if="theme.is_active"
                        class="absolute right-3 top-3 rounded-full px-2 py-0.5 font-mono text-[10px] font-semibold"
                        :style="{ background: 'rgb(var(--accent-500) / 0.15)', color: 'rgb(var(--accent-400))' }"
                    >
                        LIVE
                    </span>
                </button>
                <div v-if="!themes.some((t) => t.is_preset)" class="rounded-2xl border border-dashed border-ink-border px-4 py-10 text-center text-sm text-neutral-500">
                    No presets found — run <code class="font-mono">php artisan migrate</code>.
                </div>
            </div>
        </section>

        <!-- Customize -->
        <section class="rounded-2xl border border-ink-border bg-ink-card p-6 sm:p-8" aria-label="Customize">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold">Customize</h2>
                    <p class="mt-1 text-sm text-neutral-500">Pick an accent and a background; the full scale and surfaces are derived for you.</p>
                </div>
                <button type="button" class="rounded-lg border border-ink-border px-3 py-2 text-xs text-neutral-300 transition hover:border-accent-500/50 hover:text-accent-400" @click="showAdvanced = !showAdvanced">
                    {{ showAdvanced ? 'Hide advanced' : 'Advanced colors' }}
                </button>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <!-- Accent -->
                <div>
                    <span class="mb-3 block text-sm font-medium text-neutral-200">Accent color</span>
                    <div class="flex items-center gap-4">
                        <input type="color" :value="palette.accent_500" class="h-12 w-16 cursor-pointer rounded-lg border border-ink-border bg-ink p-1" @input="setAccent($event.target.value)" />
                        <div>
                            <p class="font-mono text-sm text-white">{{ palette.accent_500 }}</p>
                            <p class="mt-0.5 text-xs text-neutral-500">Used for buttons, links, highlights and accents.</p>
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2" aria-hidden="true">
                        <span v-for="key in ['accent_300', 'accent_400', 'accent_500', 'accent_600']" :key="key" class="h-8 flex-1 rounded-lg border border-white/10" :style="{ background: palette[key] }" />
                    </div>
                </div>

                <!-- Background -->
                <div>
                    <span class="mb-3 block text-sm font-medium text-neutral-200">Background</span>
                    <div class="flex items-center gap-4">
                        <input type="color" :value="palette.ink" class="h-12 w-16 cursor-pointer rounded-lg border border-ink-border bg-ink p-1" @input="setBackground($event.target.value)" />
                        <div>
                            <p class="font-mono text-sm text-white">{{ palette.ink }}</p>
                            <p class="mt-0.5 text-xs text-neutral-500">Soft, card and border shades adapt automatically.</p>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button
                            v-for="swatch in backgroundSwatches"
                            :key="swatch.hex"
                            type="button"
                            class="inline-flex items-center gap-2 rounded-lg border border-ink-border px-2.5 py-1.5 text-xs text-neutral-400 transition hover:border-accent-500/50 hover:text-neutral-200"
                            :class="palette.ink === swatch.hex ? 'border-accent-500/60' : ''"
                            @click="setBackground(swatch.hex)"
                        >
                            <span class="h-3.5 w-3.5 rounded border border-white/10" :style="{ background: swatch.hex }" />
                            {{ swatch.label }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Advanced fine-tuning -->
            <div v-if="showAdvanced" class="mt-8 border-t border-ink-border pt-8">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    <Field v-for="item in [...colorGroup.accent, ...colorGroup.surfaces]" :key="item.key" :label="item.label" :hint="item.hint">
                        <div class="flex items-center gap-3 rounded-xl border border-ink-border bg-ink px-3 py-2.5">
                            <input type="color" :value="palette[item.key]" class="h-7 w-9 cursor-pointer border-0 bg-transparent p-0" @input="palette[item.key] = normalizeHex($event.target.value)" />
                            <input
                                :value="palette[item.key]"
                                type="text"
                                class="w-full bg-transparent font-mono text-sm text-white outline-none"
                                @change="palette[item.key] = normalizeHex($event.target.value)"
                            />
                        </div>
                    </Field>
                </div>
                <p class="mt-4 text-xs text-neutral-500">Tip: keep the background family dark for the best contrast with the site&rsquo;s light text.</p>
            </div>
        </section>

        <!-- Saved custom themes -->
        <section aria-label="Saved themes">
            <h2 class="text-lg font-semibold">Your themes</h2>
            <p class="mt-1 text-sm text-neutral-500">Custom combinations you&rsquo;ve saved. One is always live.</p>
            <div v-if="themes.some((t) => !t.is_preset)" class="mt-6 divide-y divide-ink-border overflow-hidden rounded-2xl border border-ink-border bg-ink-card">
                <div v-for="theme in themes.filter((t) => !t.is_preset)" :key="theme.id" class="flex flex-wrap items-center gap-4 px-6 py-4">
                    <span class="flex -space-x-1">
                        <span v-for="key in ['accent_500', 'accent_400', 'ink', 'ink_card']" :key="key" class="h-6 w-6 rounded-full border border-white/10" :style="{ background: theme.colors[key] }" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ theme.name }}</p>
                        <p class="text-xs text-neutral-500">
                            {{ theme.is_active ? 'Currently live on the portfolio' : editingId === theme.id ? 'Being edited' : 'Saved' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button v-if="!theme.is_active" type="button" class="rounded-lg border border-ink-border px-3 py-2 text-xs text-neutral-300 transition hover:border-accent-500/50 hover:text-accent-400" @click="editTheme(theme)">
                            Edit
                        </button>
                        <button v-if="!theme.is_active" type="button" class="rounded-lg bg-accent-500 px-3 py-2 text-xs font-semibold text-black transition hover:bg-accent-400" @click="activate(theme)">
                            Activate
                        </button>
                        <button type="button" class="rounded-lg border border-ink-border px-3 py-2 text-xs text-neutral-300 transition hover:border-red-500/50 hover:text-red-400" @click="destroy(theme)">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
            <p v-else class="mt-6 rounded-2xl border border-dashed border-ink-border px-4 py-10 text-center text-sm text-neutral-500">
                Nothing saved yet. Customize above and hit “Save as new theme”.
            </p>
        </section>

        <!-- Save bar -->
        <div class="rounded-2xl border border-ink-border bg-ink-card p-6">
            <div class="flex flex-wrap items-end gap-6">
                <Field label="Theme name" :error="form.errors.name" class="w-full max-w-sm">
                    <input v-model="name" type="text" required class="w-full rounded-xl border border-ink-border bg-ink px-4 py-3 text-white placeholder-neutral-600 transition focus:border-accent-500 focus:outline-none focus:ring-2 focus:ring-accent-500/30" placeholder="e.g. My signature look" />
                </Field>
                <div class="flex flex-1 flex-wrap items-center justify-end gap-3 pb-2">
                    <button
                        type="submit"
                        :disabled="form.processing || !name.trim()"
                        class="rounded-xl bg-accent-500 px-6 py-3 text-sm font-semibold text-black transition hover:bg-accent-400 disabled:opacity-60"
                    >
                        {{ form.processing ? 'Saving…' : (editingId ? 'Save & apply' : 'Save as new theme') }}
                    </button>
                </div>
            </div>
            <p class="mt-4 text-xs text-neutral-500">
                Saving makes this combination the live theme on your public portfolio immediately.
            </p>
        </div>
    </form>
</template>
