<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\TimelineItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function index(): Response
    {
        // The raw content is cached for an hour and invalidated whenever any
        // content changes on the public page (see AppServiceProvider), so the
        // homepage runs its queries once instead of on every visit.
        $data = Cache::remember('portfolio.index', now()->addHour(), function () {
            // Unpublished items are excluded from the public site.
            return [
                'projects' => Project::query()
                    ->with('category')
                    ->where('is_published', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),

                'skills' => Skill::query()
                    ->with('category')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),

                'projectCategories' => Category::query()
                    ->where('type', 'project')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),

                'skillCategories' => Category::query()
                    ->where('type', 'skill')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),

                'services' => Service::query()
                    ->orderBy('sort_order')
                    ->get(),

                'timeline' => TimelineItem::query()
                    ->orderBy('sort_order')
                    ->get(),

                'education' => Education::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),

            ];
        });

        return Inertia::render('Portfolio', [
            // Grouped by category so each section renders its own header.
            'projectGroups' => $this->groups($data['projectCategories'], $data['projects']),
            'skillGroups' => $this->groups($data['skillCategories'], $data['skills'], function (Skill $skill) {
                return [
                    'id' => $skill->id,
                    'name' => $skill->name,
                    'description' => $skill->description,
                    'icon' => $skill->icon,
                    'proficiency' => $skill->proficiency,
                    'category_id' => $skill->category_id,
                    'category_key' => $skill->category?->key,
                    'category' => $skill->category?->name,
                ];
            }),

            'services' => $data['services'],

            'timeline' => $data['timeline'],

            'education' => $data['education'],

        ]);
    }

    /**
     * Turn categories + their items into ordered groups, dropping any
     * category that has no items so the public page stays clean.
     *
     * @param  Collection<int, Category>  $categories
     * @param  Collection<int, Project|Skill>  $items
     * @param  (callable(object): array<string, mixed>)|null  $map
     * @return list<array{id: int, key: string, name: string, items: Collection<int, mixed>}>
     */
    private function groups(Collection $categories, Collection $items, ?callable $map = null): array
    {
        return $categories
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'key' => $category->key,
                'name' => $category->name,
                'items' => $items
                    ->where('category_id', $category->id)
                    ->values()
                    ->map(fn ($item) => $map ? $map($item) : $item),
            ])
            ->filter(fn (array $group) => $group['items']->isNotEmpty())
            ->values()
            ->all();
    }
}
