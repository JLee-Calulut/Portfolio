<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->after('category')
                ->constrained('categories')
                ->nullOnDelete();
        });

        // Convert existing string categories (frontend, backend, …) into
        // real Category rows so existing data isn't lost.
        $keys = DB::table('skills')
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');

        foreach ($keys as $index => $key) {
            $id = DB::table('categories')->insertGetId([
                'type' => 'skill',
                'name' => Str::headline($key),
                'key' => $key,
                'sort_order' => $index,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('skills')->where('category', $key)->update(['category_id' => $id]);
        }

        // SQLite refuses to drop a column while an index still references it,
        // so drop the old composite index first (also keeps MySQL/TiDB happy).
        Schema::table('skills', function (Blueprint $table) {
            $table->dropIndex(['category', 'sort_order']);
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            $table->string('category')->nullable()->after('category_id');
        });

        DB::table('skills')->orderBy('id')->chunkById(100, function ($skills) {
            foreach ($skills as $skill) {
                $key = $skill->category_id
                    ? DB::table('categories')->where('id', $skill->category_id)->value('key')
                    : null;

                DB::table('skills')->where('id', $skill->id)->update(['category' => $key]);
            }
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->index(['category', 'sort_order']);
        });
    }
};
