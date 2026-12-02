<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the `themes` table and seed the built-in preset palettes.
     *
     * Each row is a complete color combination for the portfolio: the four
     * accent shades plus the four background surfaces. The active row is
     * rendered as CSS variables on every page by the root template.
     */
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_preset')->default(false)->index();
            $table->string('accent_300')->nullable();
            $table->string('accent_400')->nullable();
            $table->string('accent_500')->nullable();
            $table->string('accent_600')->nullable();
            $table->string('ink')->nullable();
            $table->string('ink_soft')->nullable();
            $table->string('ink_card')->nullable();
            $table->string('ink_border')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->timestamps();
        });

        DB::table('themes')->insert([
            [
                'name' => 'Ember',
                'is_preset' => true,
                'accent_300' => '#fdba74',
                'accent_400' => '#fb923c',
                'accent_500' => '#f97316',
                'accent_600' => '#ea580c',
                'ink' => '#050505',
                'ink_soft' => '#111111',
                'ink_card' => '#171717',
                'ink_border' => '#262626',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ocean',
                'is_preset' => true,
                'accent_300' => '#7dd3fc',
                'accent_400' => '#38bdf8',
                'accent_500' => '#0ea5e9',
                'accent_600' => '#0284c7',
                'ink' => '#020617',
                'ink_soft' => '#0b1220',
                'ink_card' => '#111a2c',
                'ink_border' => '#1f2a3d',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Midnight',
                'is_preset' => true,
                'accent_300' => '#93c5fd',
                'accent_400' => '#60a5fa',
                'accent_500' => '#3b82f6',
                'accent_600' => '#2563eb',
                'ink' => '#050a18',
                'ink_soft' => '#0c1730',
                'ink_card' => '#122044',
                'ink_border' => '#23345e',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Forest',
                'is_preset' => true,
                'accent_300' => '#6ee7b7',
                'accent_400' => '#34d399',
                'accent_500' => '#10b981',
                'accent_600' => '#059669',
                'ink' => '#02130c',
                'ink_soft' => '#081f14',
                'ink_card' => '#0d2a1c',
                'ink_border' => '#1c4835',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Violet',
                'is_preset' => true,
                'accent_300' => '#c4b5fd',
                'accent_400' => '#a78bfa',
                'accent_500' => '#8b5cf6',
                'accent_600' => '#7c3aed',
                'ink' => '#0b0716',
                'ink_soft' => '#171026',
                'ink_card' => '#1e1333',
                'ink_border' => '#332450',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Crimson',
                'is_preset' => true,
                'accent_300' => '#fca5a5',
                'accent_400' => '#f87171',
                'accent_500' => '#ef4444',
                'accent_600' => '#dc2626',
                'ink' => '#100404',
                'ink_soft' => '#1c0a0a',
                'ink_card' => '#261010',
                'ink_border' => '#43201f',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amber',
                'is_preset' => true,
                'accent_300' => '#fcd34d',
                'accent_400' => '#fbbf24',
                'accent_500' => '#f59e0b',
                'accent_600' => '#d97706',
                'ink' => '#0d0702',
                'ink_soft' => '#1a0f05',
                'ink_card' => '#241505',
                'ink_border' => '#462f17',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rose',
                'is_preset' => true,
                'accent_300' => '#fda4af',
                'accent_400' => '#fb7185',
                'accent_500' => '#f43f5e',
                'accent_600' => '#e11d48',
                'ink' => '#140510',
                'ink_soft' => '#21101a',
                'ink_card' => '#2b1521',
                'ink_border' => '#4a2940',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Teal',
                'is_preset' => true,
                'accent_300' => '#5eead4',
                'accent_400' => '#2dd4bf',
                'accent_500' => '#14b8a6',
                'accent_600' => '#0d9488',
                'ink' => '#021816',
                'ink_soft' => '#072a27',
                'ink_card' => '#0c3733',
                'ink_border' => '#1a5c55',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
