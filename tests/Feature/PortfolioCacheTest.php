<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_primes_the_content_cache(): void
    {
        $this->get('/')->assertOk();

        $this->assertTrue(Cache::has('portfolio.index'));
    }

    public function test_publishing_content_through_the_admin_panel_flushes_the_cache(): void
    {
        $category = Category::create(['type' => 'project', 'name' => 'Full Stack', 'key' => 'full-stack', 'sort_order' => 0]);
        Project::create([
            'title' => 'Before edit',
            'slug' => 'before-edit',
            'category_id' => $category->id,
            'description' => 'Original description.',
            'is_published' => true,
        ]);

        // Prime the cache.
        $this->get('/');
        $this->assertTrue(Cache::has('portfolio.index'));

        // Editing a project via the admin panel must invalidate the cache…
        $admin = Admin::create(['name' => 'Test Admin', 'email' => 'admin@example.com', 'password' => 'password']);
        $project = Project::first();

        $this->actingAs($admin, 'admin')
            ->put("/admin/projects/{$project->id}", [
                'title' => 'After edit',
                'category_id' => $category->id,
                'description' => 'Updated description.',
                'tech_stack' => [],
                'is_published' => true,
            ]);

        $this->assertFalse(Cache::has('portfolio.index'));

        // …and the next visit should show the fresh content.
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')
            ->where('projectGroups', fn ($groups) => $groups
                ->flatMap(fn (array $group) => collect($group['items'])->pluck('title'))
                ->contains('After edit')));
    }

    public function test_deleting_a_testimonial_flushes_the_cache(): void
    {
        $this->get('/');
        $this->assertTrue(Cache::has('portfolio.index'));

        \App\Models\Testimonial::create(['author' => 'Temporary', 'quote' => 'Will be deleted.', 'is_published' => true]);
        \App\Models\Testimonial::query()->latest('id')->first()->delete();

        $this->assertFalse(Cache::has('portfolio.index'));
    }
}
