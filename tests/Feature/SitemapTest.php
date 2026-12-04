<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_static_and_published_project_urls(): void
    {
        $category = Category::create(['type' => 'project', 'name' => 'Full Stack', 'key' => 'full-stack', 'sort_order' => 0]);
        Project::create([
            'title' => 'Indexed project',
            'slug' => 'indexed-project',
            'category_id' => $category->id,
            'description' => 'Should appear in the sitemap.',
            'is_published' => true,
        ]);
        Project::create([
            'title' => 'Draft project',
            'slug' => 'draft-project',
            'category_id' => $category->id,
            'description' => 'Should not appear in the sitemap.',
            'is_published' => false,
        ]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('/projects/indexed-project', escape: false)
            ->assertDontSee('/projects/draft-project', escape: false)
            ->assertSee(url('/'), escape: false);
    }

    public function test_robots_txt_points_at_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
            ->assertSee('User-agent: *', escape: false)
            ->assertSee('Sitemap:', escape: false)
            ->assertSee('sitemap.xml', escape: false);
    }
}
