<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add case-study content so each project can power its own detail page.
     * `case_study` is the long-form narrative; `highlights` stores structured
     * problem/approach/result points rendered as cards on the page.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->text('case_study')->nullable()->after('description');
            $table->json('highlights')->nullable()->after('case_study');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['case_study', 'highlights']);
        });
    }
};
