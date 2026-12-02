# John Lee Calulut — Full-Stack Portfolio

A production-ready personal portfolio built with **Laravel 12 + Vue 3 + Inertia.js + Tailwind CSS + MySQL**.

Dark orange/black developer theme, fixed expanding sidebar, scroll-spy navigation,
database-driven sections, and a validated contact form that stores messages in MySQL.

Includes a full **admin panel** at `/admin` — secure login, dashboard, and CRUD for
categories, projects, skills, services, timeline entries, education, testimonials,
certifications, contact messages, plus a **Theme** manager that lets you recolor the
whole portfolio (accent + background palettes) with an instant live preview.

Highlights added for hiring credibility:

- **Case-study pages** — every project can have a long-form write-up at `/projects/{slug}`
  (`case_study` narrative + `highlights` proof points), linked from the card's "Case Study" button.
- **Downloadable résumé** — `public/resume.pdf` with a button in the hero and contact sections;
  regenerate or replace the file as needed.
- **Testimonials** — author/role/company/quote CRUD, shown as a section on the homepage.
- **Certifications** — title/issuer/credential ID/URL/date CRUD, shown as a section on the homepage.
- **Availability badge** — "Available for work" indicator in the hero and contact sections.

## Requirements

- PHP 8.2+ with Composer
- Node.js 18+ with npm
- MySQL 8 (or MariaDB 10.3+)

## Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Create a MySQL database called `portfolio`
#    (or edit DB_DATABASE / DB_USERNAME / DB_PASSWORD in .env)

# 4. Create tables and seed the portfolio content + admin account
php artisan migrate --seed

# 5. Run it
php artisan serve        # backend  → http://localhost:8000
npm run dev              # Vite dev server (separate terminal)
```

For production: `npm run build`, then serve with your usual Laravel stack.

## Testing

The suite uses in-memory SQLite so it's fully isolated (see `phpunit.xml`):

```bash
php artisan test
```

Covers the portfolio homepage (grouping, publish filters, skill mapping,
testimonials/certifications), project case-study pages, contact form
(validation, HTML stripping, rate limiting), admin CRUD + auth, sitemap,
robots.txt, and cache invalidation.

## Caching

The homepage content is cached for 1 hour (`Cache::remember('portfolio.index', ...)`
in `PortfolioController`). It's invalidated automatically whenever any public
content changes — projects, skills, categories, services, timeline, education,
testimonials, or certifications are created, updated, or deleted
(see `AppServiceProvider`). `php artisan cache:clear` clears everything.

## SEO & social sharing

- Root Blade (`resources/views/app.blade.php`) ships canonical, Open Graph +
  Twitter cards, `theme-color`, and JSON-LD `Person` structured data, now with
  a branded `og:image` at `public/images/og-image.png`.
- Project detail pages inject dynamic og:title / og:description / og:image /
  canonical per page via Inertia `<Head>`.
- `/sitemap.xml` lists the static pages and every published project URL.
- `/robots.txt` is served dynamically and points at the sitemap, so it always
  matches your APP_URL.

## Admin panel

Visit **http://localhost:8000/admin**. The seeded login defaults to:

- Email: `admin@johncalulut.dev`
- Password: `password`

Override these before seeding via `ADMIN_NAME`, `ADMIN_EMAIL`, and `ADMIN_PASSWORD`
in `.env` — and **change the password before deploying publicly**.

Manage from the dashboard:

- **Projects** — title, slug, category, description, thumbnail, tech stack, GitHub / demo URLs, case study + highlights, publish toggle, ordering
- **Skills** — name, category, description, icon, proficiency 0–100, ordering
- **Categories** — the divisions that group projects and skills on the portfolio; add, rename, reorder, or delete them, e.g. a "Full Stack" and "Computer Networks" project section
- **Services** — title, description, icon, ordering
- **Timeline** — title, subtitle, description, period, ordering
- **Education** — institution, degree, field of study, location, period, description, ordering
- **Testimonials** — author, role, company, quote, publish toggle, ordering
- **Certifications** — title, issuer, credential ID, verification URL, date, publish toggle, ordering
- **Messages** — read/unread inbox from the contact form, with per-message view, reply (mailto), mark all read, and delete
- **Theme** — pick a preset palette or customize your own accent + background combination; the active theme is applied site-wide as CSS variables (public page, admin panel, favicon and browser theme color)

## Architecture

```
Laravel
  routes/web.php            → GET / · GET /home (redirect) · POST /contact (throttled)
  routes/admin.php          → /admin auth + dashboard + CRUD (registered from web.php)
  app/Http/Controllers/Admin → Auth, Dashboard, Project, Skill, Service, TimelineItem, Education, ContactMessage
  app/Http/Middleware       → EnsureAdmin, RedirectIfAdmin (admin.auth / admin.guest aliases)
  Models + migrations       → projects, skills, services, timeline_items, education, contact_messages, admins
  PortfolioController       → loads projects / skills / services / timeline / education from MySQL
  ContactController         → stores validated ContactMessage records
  StoreContactMessageRequest→ sanitization + server-side validation rules

Vue (via Inertia)
  resources/js/Pages/Portfolio.vue
  resources/js/Pages/Projects/Show.vue               → public case-study detail page
  resources/js/Components/Sections/EducationSection.vue   → DB-driven education cards
  resources/js/Components/Sections/CertificationsSection.vue → credential cards
  resources/js/Components/Sections/TestimonialsSection.vue → quote cards
  resources/js/Pages/Admin                             → AdminLogin, Dashboard + CRUD screens
  resources/js/Components/Admin                        → AdminLayout (sidebar/topbar), Field helper
  resources/js/Components/                             → Layout, Navigation, UI, Buttons, Cards, Timeline, Forms, Sections
  resources/js/Composables/                            → useScrollSpy, useScrollReveal, useTheme
  resources/js/Data/site.js                            → single source of truth: name, role, nav, socials, contact info
```

## Customizing content

- **Site-wide info** (name, role, navigation, socials, email): `resources/js/Data/site.js`.
  Replace the placeholder GitHub/LinkedIn URLs there with your real profiles.
- **Projects, skills, services, timeline, education**: use the admin panel at `/admin`,
  or edit the rows in `database/seeders/DatabaseSeeder.php` and re-run
  `php artisan migrate:fresh --seed`.
- **Education section**: fully database-driven — add or edit entries at
  `/admin/education` and the public section updates automatically.
- **Case-study pages**: set a `case_study` and `highlights` on a project from
  `/admin/projects` and the card links to `/projects/{slug}` automatically.
- **Résumé**: replace `public/resume.pdf` with your current CV — the hero and
  contact sections link to it.
- **⚠️ Seeded testimonials & certifications are placeholders.** The seeder adds
  sample rows so the sections render. Replace them with your real quotes and
  credentials at `/admin/testimonials` and `/admin/certifications` before
  deploying publicly.
- **Contact messages**: stored in the `contact_messages` table and viewable in the admin inbox.

## Security notes

- CSRF protection on every POST (Laravel web middleware + Inertia shares the token).
- All contact input is sanitized and validated server-side; nothing is mass-assignable
  outside each model's `$fillable` list.
- The contact endpoint is rate-limited to 5 submissions per minute per IP; the admin
  login is throttled as well.
- Admin routes require authentication via a dedicated session guard.
- No secrets in the repo — everything sensitive lives in `.env`.
