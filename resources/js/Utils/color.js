/**
 * Color helpers for the admin theme editor.
 * Works with 3- or 6-digit hex strings; all output is normalized to `#rrggbb`.
 */

const clamp = (v) => Math.max(0, Math.min(255, Math.round(v)));

export function normalizeHex(hex) {
    if (typeof hex !== 'string') return '#000000';
    let value = hex.trim().replace(/^#/, '');
    if (/^[0-9a-fA-F]{3}$/.test(value)) {
        value = value[0].repeat(2) + value[1].repeat(2) + value[2].repeat(2);
    }
    if (!/^[0-9a-fA-F]{6}$/.test(value)) return '#000000';
    return `#${value.toLowerCase()}`;
}

/** -> [r, g, b] */
export function hexToRgb(hex) {
    const value = normalizeHex(hex).slice(1);
    return [
        parseInt(value.slice(0, 2), 16),
        parseInt(value.slice(2, 4), 16),
        parseInt(value.slice(4, 6), 16),
    ];
}

export function rgbToHex([r, g, b]) {
    return `#${[r, g, b].map((v) => clamp(v).toString(16).padStart(2, '0')).join('')}`;
}

/** Mix two hex colors; t = 0 returns a, t = 1 returns b. */
export function mix(a, b, t) {
    const [ar, ag, ab] = hexToRgb(a);
    const [br, bg, bb] = hexToRgb(b);
    const mixChannel = (x, y) => x + (y - x) * t;
    return rgbToHex([
        mixChannel(ar, br),
        mixChannel(ag, bg),
        mixChannel(ab, bb),
    ]);
}

/** Space-separated `r g b` triplet for CSS `rgb(var(--x))`. */
export function toTriplet(hex) {
    return hexToRgb(hex).join(' ');
}

/**
 * Derive the 300–600 accent scale from a single base accent color,
 * tuned to feel close to Tailwind's default color ramps.
 */
export function deriveAccentShades(base) {
    const accent500 = normalizeHex(base);
    return {
        accent_300: mix(accent500, '#ffffff', 0.42),
        accent_400: mix(accent500, '#ffffff', 0.18),
        accent_500,
        accent_600: mix(accent500, '#000000', 0.22),
    };
}

/**
 * Derive soft / card / border surfaces from a base background color.
 * The ratios reproduce the original Ember palette for #050505.
 */
export function deriveSurfaces(base) {
    const ink = normalizeHex(base);
    return {
        ink_soft: mix(ink, '#ffffff', 0.067),
        ink_card: mix(ink, '#ffffff', 0.09),
        ink_border: mix(ink, '#ffffff', 0.149),
    };
}

/** Hex color to RGB triplet string, or null when invalid. */
export function toCssVariable(name, hex) {
    try {
        return [name, toTriplet(hex)];
    } catch {
        return [name, '5 5 5'];
    }
}

/** Full CSS variable map for a colors object. */
export function colorsToVariables(colors) {
    const keys = ['ink', 'ink_soft', 'ink_card', 'ink_border', 'accent_300', 'accent_400', 'accent_500', 'accent_600'];
    const map = {};
    for (const key of keys) {
        map[`--${key.replace(/_/g, '-')}`] = colors[key] ? toTriplet(colors[key]) : null;
    }
    return map;
}

/** Apply (or remove) a color map as CSS variables on the document root. */
export function applyThemeToDocument(colors) {
    const root = document.documentElement;
    if (!colors) {
        return;
    }
    const vars = colorsToVariables(colors);
    for (const [name, value] of Object.entries(vars)) {
        if (value) root.style.setProperty(name, value);
        else root.style.removeProperty(name);
    }
}
