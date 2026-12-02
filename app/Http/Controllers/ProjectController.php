<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Render the case-study detail page for a published project.
     */
    public function show(string $slug): Response
    {
        $project = Project::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return Inertia::render('Projects/Show', [
            'project' => [
                'id' => $project->id,
                'title' => $project->title,
                'slug' => $project->slug,
                'category' => $project->category?->name,
                'description' => $project->description,
                'thumbnail' => $project->thumbnail,
                'tech_stack' => $project->tech_stack ?? [],
                'github_url' => $project->github_url,
                'demo_url' => $project->demo_url,
                'case_study' => $project->case_study,
                'highlights' => $project->highlights ?? [],
            ],
            // Related published projects for a "More work" strip at the bottom.
            'moreProjects' => Project::query()
                ->with('category')
                ->where('is_published', true)
                ->where('id', '!=', $project->id)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Project $item) => [
                    'id' => $item->id,
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'category' => $item->category?->name,
                    'thumbnail' => $item->thumbnail,
                    'url' => route('projects.show', $item->slug),
                ]),
        ]);
    }
}
