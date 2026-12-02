<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\TimelineItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        // Invalidate the homepage content cache (portfolio.index) whenever any
        // content that renders on the public page is created, updated, or
        // deleted — so edits in the admin panel show up immediately.
        foreach ($this->contentModels() as $model) {
            $model::saved(fn () => Cache::forget('portfolio.index'));
            $model::deleted(fn () => Cache::forget('portfolio.index'));
        }
    }

    /**
     * Models whose rows appear on the public portfolio page.
     *
     * @return list<class-string>
     */
    private function contentModels(): array
    {
        return [
            Project::class,
            Skill::class,
            Category::class,
            Service::class,
            TimelineItem::class,
            Education::class,
        ];
    }
}
