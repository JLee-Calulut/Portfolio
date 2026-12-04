<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Education;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\TimelineItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the portfolio with its initial content so the site works
     * immediately after `php artisan migrate --seed`, and create the
     * default admin account used to log into /admin.
     */
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedSkills();
        $this->seedServices();
        $this->seedProjects();
        $this->seedTimeline();
        $this->seedEducation();
    }

    /**
     * Default admin account. Configure via ADMIN_EMAIL / ADMIN_NAME /
     * ADMIN_PASSWORD in .env; falls back to safe local defaults.
     */
    private function seedAdmin(): void
    {
        Admin::query()->firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@johncalulut.dev')],
            [
                'name' => env('ADMIN_NAME', 'John Lee Calulut'),
                'password' => env('ADMIN_PASSWORD', 'password'),
            ],
        );
    }

    private function seedSkills(): void
    {
        // Categories are dashboard-managed now. Seed the classic four so the
        // section starts complete; add more from /admin/categories anytime.
        $categoryIds = [
            'frontend' => $this->category('skill', 'Frontend', 'frontend', 0),
            'backend' => $this->category('skill', 'Backend', 'backend', 1),
            'database' => $this->category('skill', 'Database', 'database', 2),
            'tools' => $this->category('skill', 'Tools', 'tools', 3),
        ];

        $skills = [
            // Frontend
            ['name' => 'Vue.js',       'category_id' => $categoryIds['frontend'], 'description' => 'Reactive interfaces with the Composition API.', 'icon' => 'vue',        'proficiency' => 62],
            ['name' => 'JavaScript',   'category_id' => $categoryIds['frontend'], 'description' => 'Dynamic browser behavior and modern ES6+ features.','icon' => 'javascript', 'proficiency' => 64],
            ['name' => 'HTML',         'category_id' => $categoryIds['frontend'], 'description' => 'Semantic, accessible structure for the web.',   'icon' => 'html',       'proficiency' => 60],
            ['name' => 'CSS',          'category_id' => $categoryIds['frontend'], 'description' => 'Layouts, animations, responsive design.',       'icon' => 'css',        'proficiency' => 58],
            ['name' => 'Tailwind CSS', 'category_id' => $categoryIds['frontend'], 'description' => 'Utility-first styling and design systems.',     'icon' => 'tailwind',   'proficiency' => 70],

            // Backend
            ['name' => 'Laravel',      'category_id' => $categoryIds['backend'],  'description' => 'MVC apps, Eloquent, queues, validation.',       'icon' => 'laravel',    'proficiency' => 63],
            ['name' => 'PHP',          'category_id' => $categoryIds['backend'],  'description' => 'Server-side logic and modern PHP 8 backends.',  'icon' => 'php',        'proficiency' => 57],
            ['name' => 'REST APIs',    'category_id' => $categoryIds['backend'],  'description' => 'Clean, versioned API design and auth.',         'icon' => 'api',        'proficiency' => 61],

            // Database
            ['name' => 'MySQL',        'category_id' => $categoryIds['database'], 'description' => 'Schema design, indexes, and query tuning.',     'icon' => 'database',   'proficiency' => 56],

            // Tools
            ['name' => 'Git',          'category_id' => $categoryIds['tools'],    'description' => 'Branching, reviews, clean history.',            'icon' => 'git',        'proficiency' => 65],
            ['name' => 'GitHub',       'category_id' => $categoryIds['tools'],    'description' => 'Collaboration, issues, CI workflows.',          'icon' => 'github',     'proficiency' => 63],
            ['name' => 'Vite',         'category_id' => $categoryIds['tools'],    'description' => 'Fast builds and hot module reload.',            'icon' => 'vite',       'proficiency' => 59],
            ['name' => 'VS Code',      'category_id' => $categoryIds['tools'],    'description' => 'Daily editor, debugging, extensions.',          'icon' => 'vscode',     'proficiency' => 61],
        ];

        foreach ($skills as $index => $skill) {
            Skill::create([...$skill, 'sort_order' => $index]);
        }
    }

    private function seedServices(): void
    {
        $services = [
            ['title' => 'Frontend Development',      'description' => 'Modern, responsive and interactive interfaces with Vue and Tailwind CSS.',  'icon' => 'monitor'],
            ['title' => 'Backend Development',       'description' => 'Laravel-powered APIs and backend systems with clean architecture.',         'icon' => 'server'],
            ['title' => 'Full-Stack Development',    'description' => 'Complete web applications using Laravel and Vue, end to end.',              'icon' => 'layers'],
            ['title' => 'UI Component Development',  'description' => 'Reusable and maintainable UI components your team can build on.',           'icon' => 'components'],
            ['title' => 'Responsive Web Design',     'description' => 'Interfaces optimized for desktop, tablet and mobile.',                      'icon' => 'devices'],
        ];

        foreach ($services as $index => $service) {
            Service::create([...$service, 'sort_order' => $index]);
        }
    }

    private function seedProjects(): void
    {
        $fullStackId = $this->category('project', 'Full Stack', 'full-stack', 0);

        $projects = [
            [
                'title' => 'ERP System (Laravel + Vue)',
                'slug' => 'erp-system',
                'category_id' => $fullStackId,
                'description' => 'An Enterprise Resource Planning (ERP) system designed to centralize and streamline business operations through a single platform. It helps organize business data, manage daily processes, and improve efficiency by reducing manual work and keeping information accessible in one place.',
                'thumbnail' => '/images/projects/ERP_THUMBNAIL.png',
                'tech_stack' => ['Laravel', 'Vue.js', 'Inertia.js', 'Tailwind CSS', 'MySQL'],
                'github_url' => 'https://github.com/JLee-Calulut/ERP',
                'demo_url' => '/',
                'case_study' => "Built to bring business operations into one system, reduce manual work, keep records organized, and make it easier to track daily activities and access important business information.",
                'highlights' => [
                    'Keeps business information organized and accessible in one system.',
                    'Tracks inventory levels, product availability, and stock movements.',
                    'Manages daily sales, purchases, and business transactions.',
                    'Provides real-time insights and reporting for informed decision-making.',
                ],
            ],
        ];

        foreach ($projects as $index => $project) {
            Project::create([...$project, 'sort_order' => $index]);
        }
    }

    /**
     * Find or create a reusable category row and return its id.
     */
    private function category(string $type, string $name, string $key, int $sortOrder): int
    {
        return Category::firstOrCreate(
            ['type' => $type, 'key' => $key],
            ['name' => $name, 'sort_order' => $sortOrder],
        )->id;
    }

    private function seedTimeline(): void
    {
        // A "Development Journey" — real milestones, no invented employers.
        // Replace the self-study phases with real roles whenever you have them.
        $items = [
            [
                'title' => 'Computer Engineering',
                'subtitle' => 'Pangasinan State University',
                'description' => 'Formal foundation in programming, data structures, software engineering, database systems, and computer networks.',
                'period' => '2015 – 2021',
            ],
            [
                'title' => 'Documentation Staff',
                'subtitle' => 'NFMC - Nutridense Food Manufacturing Corporation',
                'description' => 'Maintained and organized company records, prepared reports, and ensured compliance with documentation standards.',
                'period' => 'April 2025 – August 2025',
            ],
            [
                'title' => 'SUC Clerk',
                'subtitle' => 'SM Dagupan - Hypermarket',
                'description' => 'Assisted customers, managed inventory, and maintained a clean and organized sales floor.',
                'period' => 'October 2025 – March 2026',
            ],
            [
                'title' => 'Web Development Foundations',
                'subtitle' => 'Self-driven learning',
                'description' => 'HTML, CSS, and JavaScript fundamentals — building a strong base in how the web actually works.',
                'period' => 'July 2026 - Present',
            ],
            [
                'title' => 'Frontend with Vue',
                'subtitle' => 'Self-driven learning',
                'description' => 'Component-driven interfaces, reactivity, and the Composition API for maintainable frontends.',
                'period' => 'August 2026 – Present',
            ],
            [
                'title' => 'Backend with Laravel',
                'subtitle' => 'Self-driven learning',
                'description' => 'MVC architecture, Eloquent ORM, routing, validation, and building server-side features with PHP.',
                'period' => 'August 2026 – Present',
            ],
            [
                'title' => 'Full-Stack Applications',
                'subtitle' => 'Laravel + Vue + Inertia',
                'description' => 'Connecting Laravel backends with Vue frontends through Inertia — complete applications, end to end.',
                'period' => 'September 2026 – Present',
            ],
            [
                'title' => 'Public Projects & Portfolio',
                'subtitle' => 'Shipping & sharing',
                'description' => 'Publishing the calculator, todo app and this portfolio; designing reusable UI components along the way.',
                'period' => 'October 2026 – Present',
            ],
        ];

        foreach ($items as $index => $item) {
            TimelineItem::create([...$item, 'sort_order' => $index]);
        }
    }

    private function seedEducation(): void
    {
        $entries = [
            [
                'institution' => 'Pangasinan State University',
                'degree' => 'Computer Engineering',
                'field_of_study' => 'Computer Science',
                'location' => 'Urdaneta City, Pangasinan',
                'description' => 'Core coursework in computer fundamentals, data structures, software engineering, database systems, and computer networks.',
                'period' => '2015-2021',
            ],
        ];

        foreach ($entries as $index => $entry) {
            Education::create([...$entry, 'sort_order' => $index]);
        }
    }

}
