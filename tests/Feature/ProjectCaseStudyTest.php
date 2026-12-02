<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectCaseStudyTest extends TestCase
{
    use RefreshDatabase;

    private function makeProject(array $overrides = []): Project
    {
        $category = Category::create(['type' => 'project', 'name' => 'Full Stack', 'key' => 'full-stack', 'sort_order' => 0]);

        return Project::create(array_merge([
            'title' => 'Case Study Project',
            'slug' => 'case-study-project',
            'category_id' => $category->id,
            'description' => 'Short description shown on cards.',
            'thumbnail' => '/images/projects/calculator-thumbnail.png',
            'tech_stack' => ['Laravel', 'Vue.js'],
            'github_url' => 'https://github.com/JLee-Calulut/demo',
            'demo_url' => null,
            'case_study' => "First paragraph of the write-up.\n\nSecond paragraph about the result.",
            'highlights' => ['Server-side validation', 'Reusable components'],
            'sort_order' => 0,
            'is_published' => true,
        ], $overrides));
    }

    public function test_published_project_detail_page_renders_its_case_study(): void
    {
        $this->makeProject();

        $this->get('/projects/case-study-project')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Show')
                ->where('project.title', 'Case Study Project')
                ->where('project.category', 'Full Stack')
                ->where('project.case_study', fn (string $body) => str_contains($body, 'Second paragraph'))
                ->where('project.highlights', fn ($highlights) => $highlights->contains('Reusable components'))
                ->has('moreProjects'));
    }

    public function test_unpublished_project_detail_page_returns_not_found(): void
    {
        $this->makeProject(['is_published' => false]);

        $this->get('/projects/case-study-project')->assertNotFound();
    }

    public function test_unknown_project_slug_returns_not_found(): void
    {
        $this->get('/projects/does-not-exist')->assertNotFound();
    }
}
