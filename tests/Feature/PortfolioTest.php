<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Certification;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_the_portfolio_component(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Portfolio')
                ->has('projectGroups')
                ->has('skillGroups')
                ->has('services')
                ->has('timeline')
                ->has('education')
                ->has('testimonials')
                ->has('certifications'));
    }

    public function test_unpublished_projects_are_hidden_from_the_home_page(): void
    {
        $category = $this->projectCategory('Full Stack', 'full-stack');

        Project::create($this->projectPayload('Visible project', 'visible-project', $category, isPublished: true));
        Project::create($this->projectPayload('Draft project', 'draft-project', $category, isPublished: false));

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')
            ->where('projectGroups', fn ($groups) => $this->groupedTitles($groups)->doesntContain('Draft project')));
    }

    public function test_projects_are_grouped_by_their_category(): void
    {
        $fullStack = $this->projectCategory('Full Stack', 'full-stack');
        $networks = $this->projectCategory('Computer Networks', 'networks');

        Project::create($this->projectPayload('Web app', 'web-app', $fullStack));
        Project::create($this->projectPayload('Network tool', 'network-tool', $networks));

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')
            ->where('projectGroups', function ($groups) {
                $names = $groups->pluck('name');

                return $names->contains('Full Stack') && $names->contains('Computer Networks');
            }));
    }

    public function test_only_published_testimonials_and_certifications_are_shown(): void
    {
        Testimonial::create(['author' => 'Visible', 'quote' => 'Loved it.', 'is_published' => true]);
        Testimonial::create(['author' => 'Hidden', 'quote' => 'Not shown.', 'is_published' => false]);

        Certification::create(['title' => 'Visible cert', 'is_published' => true]);
        Certification::create(['title' => 'Hidden cert', 'is_published' => false]);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')
            ->where('testimonials', fn ($items) => $items->pluck('author')->doesntContain('Hidden'))
            ->where('certifications', fn ($items) => $items->pluck('title')->doesntContain('Hidden cert')));
    }

    public function test_skill_groups_are_mapped_with_category_metadata(): void
    {
        $category = Category::create(['type' => 'skill', 'name' => 'Frontend', 'key' => 'frontend', 'sort_order' => 0]);
        Skill::create(['name' => 'Vue.js', 'category_id' => $category->id, 'proficiency' => 62, 'sort_order' => 0]);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')
            ->where('skillGroups.0.items.0', fn ($skill) => $skill['name'] === 'Vue.js' && $skill['category_key'] === 'frontend'));
    }

    /**
     * @return array<string, mixed>
     */
    private function projectPayload(string $title, string $slug, Category $category, bool $isPublished = true): array
    {
        return [
            'title' => $title,
            'slug' => $slug,
            'category_id' => $category->id,
            'description' => 'A test project.',
            'thumbnail' => null,
            'tech_stack' => ['Vue.js'],
            'github_url' => null,
            'demo_url' => '/',
            'case_study' => null,
            'highlights' => [],
            'sort_order' => 0,
            'is_published' => $isPublished,
        ];
    }

    private function projectCategory(string $name, string $key): Category
    {
        return Category::create(['type' => 'project', 'name' => $name, 'key' => $key, 'sort_order' => 0]);
    }

    /**
     * Flatten the projectGroups structure down to a collection of item titles.
     *
     * @param  \Illuminate\Support\Collection<int, array{name: string, items: array<int, array{title: string}>}>  $groups
     */
    private function groupedTitles($groups): \Illuminate\Support\Collection
    {
        return $groups->flatMap(fn (array $group) => collect($group['items'])->pluck('title'));
    }
}
