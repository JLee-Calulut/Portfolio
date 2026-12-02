<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ThemeController extends Controller
{
    /**
     * Theme manager: presets + saved custom themes + color editor.
     */
    public function index(): Response
    {
        return Inertia::render('Admin/Themes/Index', [
            'themes' => Theme::query()
                ->orderBy('is_preset', 'desc')
                ->orderBy('id')
                ->get()
                ->map(fn (Theme $theme) => $this->present($theme)),
            'activeThemeId' => Theme::active()?->id,
        ]);
    }

    /**
     * Save an unsaved combination as a new custom theme and apply it.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $theme = Theme::create([
            ...$data,
            'is_preset' => false,
        ]);

        if (($data['is_active'] ?? false) === true) {
            $theme->activate();
        }

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme “'.$theme->name.'” saved.');
    }

    /**
     * Update a theme (its colors, name, activation state).
     */
    public function update(Request $request, Theme $theme): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $theme->update($data);

        if (($data['is_active'] ?? false) === true && ! $theme->is_active) {
            $theme->activate();
        }

        Theme::forgetCache();

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme “'.$theme->name.'” updated.');
    }

    /**
     * Make a theme the live one without editing anything else.
     */
    public function activate(Request $request, Theme $theme): RedirectResponse
    {
        $theme->activate();

        return redirect()->back()->with('success', 'Theme “'.$theme->name.'” is now active.');
    }

    /**
     * Remove a saved custom theme. Presets and the active theme are protected.
     */
    public function destroy(Request $request, Theme $theme): RedirectResponse
    {
        if ($theme->is_preset) {
            return redirect()->back()->with('error', 'Built-in presets cannot be deleted.');
        }

        if ($theme->is_active) {
            return redirect()->back()->with('error', 'Activate another theme before deleting this one.');
        }

        $theme->delete();
        Theme::forgetCache();

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme “'.$theme->name.'” deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function present(Theme $theme): array
    {
        return [
            'id' => $theme->id,
            'name' => $theme->name,
            'is_preset' => $theme->is_preset,
            'is_active' => $theme->is_active,
            'colors' => [
                'accent_300' => $theme->accent_300,
                'accent_400' => $theme->accent_400,
                'accent_500' => $theme->accent_500,
                'accent_600' => $theme->accent_600,
                'ink' => $theme->ink,
                'ink_soft' => $theme->ink_soft,
                'ink_card' => $theme->ink_card,
                'ink_border' => $theme->ink_border,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        $hex = ['nullable', 'string', 'regex:/^#(?:[0-9a-fA-F]{3}){1,2}$/'];

        return [
            'name' => ['required', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
            'accent_300' => $hex,
            'accent_400' => $hex,
            'accent_500' => $hex,
            'accent_600' => $hex,
            'ink' => $hex,
            'ink_soft' => $hex,
            'ink_card' => $hex,
            'ink_border' => $hex,
        ];
    }
}
