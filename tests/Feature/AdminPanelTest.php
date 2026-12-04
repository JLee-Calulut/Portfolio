<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => 'password', // cast is 'hashed', so it's stored hashed.
        ]);
    }

    public function test_admin_routes_redirect_guests_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/projects')->assertRedirect('/admin/login');
        $this->get('/admin/skills')->assertRedirect('/admin/login');
    }

    public function test_admin_can_log_in(): void
    {
        $admin = $this->admin();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_admin_can_create_a_project(): void
    {
        $category = Category::create(['type' => 'project', 'name' => 'Full Stack', 'key' => 'full-stack', 'sort_order' => 0]);

        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/projects', [
                'title' => 'Brand new project',
                'category_id' => $category->id,
                'description' => 'A project created from the admin panel.',
                'tech_stack' => ['Vue.js', 'Tailwind CSS'],
                'github_url' => null,
                'demo_url' => null,
                'case_study' => null,
                'highlights' => [],
                'sort_order' => 0,
                'is_published' => true,
            ])
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('projects', ['title' => 'Brand new project']);
    }

    public function test_admin_can_delete_a_project(): void
    {
        $category = Category::create(['type' => 'project', 'name' => 'Full Stack', 'key' => 'full-stack', 'sort_order' => 0]);
        $project = Project::create([
            'title' => 'Doomed project',
            'slug' => 'doomed-project',
            'category_id' => $category->id,
            'description' => 'About to be deleted.',
            'is_published' => true,
        ]);

        $this->actingAs($this->admin(), 'admin')
            ->delete("/admin/projects/{$project->id}")
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }
}
