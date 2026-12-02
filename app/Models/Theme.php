<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Theme extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'is_preset',
        'accent_300',
        'accent_400',
        'accent_500',
        'accent_600',
        'ink',
        'ink_soft',
        'ink_card',
        'ink_border',
        'is_active',
    ];

    /**
     * Get the theme currently applied to the public site.
     */
    public static function active(): ?self
    {
        return Cache::remember('portfolio.active-theme', now()->addMinutes(5), function () {
            return static::query()
                ->where('is_active', true)
                ->orderByDesc('updated_at')
                ->first();
        });
    }

    /**
     * Invalidate the active-theme cache after any mutation.
     */
    public static function forgetCache(): void
    {
        Cache::forget('portfolio.active-theme');
    }

    /**
     * Mark this theme as the active one (all others become inactive).
     */
    public function activate(): void
    {
        static::query()->where('is_active', true)->update(['is_active' => false]);
        $this->update(['is_active' => true]);
        static::forgetCache();
    }

    /**
     * CSS custom properties for this theme, as raw RGB channel triplets
     * ready for `rgb(var(--x) / alpha)` usage.
     *
     * @return array<string, string>
     */
    public function cssVariables(): array
    {
        return [
            '--ink' => $this->rgbTriplet($this->ink),
            '--ink-soft' => $this->rgbTriplet($this->ink_soft),
            '--ink-card' => $this->rgbTriplet($this->ink_card),
            '--ink-border' => $this->rgbTriplet($this->ink_border),
            '--accent-300' => $this->rgbTriplet($this->accent_300),
            '--accent-400' => $this->rgbTriplet($this->accent_400),
            '--accent-500' => $this->rgbTriplet($this->accent_500),
            '--accent-600' => $this->rgbTriplet($this->accent_600),
        ];
    }

    /**
     * `#rrggbb` (or shorthand) to `r g b` channel triplet.
     */
    private function rgbTriplet(?string $hex): string
    {
        $hex = ltrim((string) $hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        if (strlen($hex) !== 6 || ! ctype_xdigit($hex)) {
            return '5 5 5'; // fall back to the Ember background
        }

        return sprintf('%d %d %d', hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2)));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_preset' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
