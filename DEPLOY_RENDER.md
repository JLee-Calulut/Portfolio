# Deploying the portfolio on Render

This app is **Laravel 12 + Inertia + Vue 3**, so Render cannot use a native
runtime — PHP is not one of them. It deploys as a **Docker web service**, with
the MySQL database hosted **outside** Render (TiDB Cloud), because Render's
filesystem is ephemeral and its free Postgres expires.

```
GitHub repo ──► Render Docker web service (php:8.3-apache, port 10000)
                        │
                        └──► TiDB Cloud Serverless (MySQL, TLS via docker/tidb-ca.pem)
```

## What was added/changed

| File | Purpose |
|---|---|
| `Dockerfile` | Runs `docker/entrypoint.sh` before Apache starts |
| `docker/entrypoint.sh` | Caches config/views, waits for DB, runs `migrate --force`, optional seed |
| `render.yaml` | Blueprint: Docker service, health check `/up`, env vars, free plan |
| `bootstrap/app.php` | `trustProxies(at: '*')` so HTTPS URLs and secure cookies work behind Render's proxy |
| `.env.example` | Documents `MYSQL_ATTR_SSL_CA` for TLS-only MySQL hosts |

---

## 1. Create the database (TiDB Cloud Starter)

1. Sign in at <https://tidbcloud.com> → **Create Cluster** / **Create Instance**
   → **Starter** (formerly Serverless) → region **Singapore** (or closest).
2. Open **SQL Editor** and run:
   ```sql
   CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```
3. Copy the connection details from **Connect**:
   - Host: `gateway01.<region>.prod.aws.tidbcloud.com`
   - Port: `4000`
   - User: `3AbC...root`
   - Password: shown once
4. Download the **CA certificate**. `docker/tidb-ca.pem` in this repo already
   looks like that file — if you regenerate it, replace that file with the new
   download.

> Using another MySQL host (PlanetScale, Aiven, etc.)? Set `MYSQL_ATTR_SSL_CA`
> to that provider's CA path, or remove the variable if TLS is not required.
> Using Render Postgres instead? You must add `pdo_pgsql` to the Dockerfile and
> switch `DB_CONNECTION` — not covered here.

> **Firewall:** a new TiDB Cloud Starter instance ships with
> `Allow_all_public_connections` enabled, so Render can connect with no extra
> setup. If you delete that rule, add `0.0.0.0/0` under
> **Settings → Networking → Authorized Networks**, because Render's outbound
> IPs are not fixed on the free plan.

## 2. Generate an APP_KEY

Laravel needs a production key. Run locally:

```powershell
php artisan key:generate --show
```

Copy the `base64:...` output — you will paste it into Render in step 4.

## 3. Commit and push

`docker/` is currently untracked, including the CA certificate. Commit
everything:

```powershell
cd C:\code\portfolio
git add Dockerfile docker/entrypoint.sh docker/tidb-ca.pem render.yaml bootstrap/app.php .env.example
git commit -m "Add Render deployment configuration"
git push origin main
```

## 4. Deploy with the Blueprint (recommended)

1. Render Dashboard → **New +** → **Blueprint**.
2. Connect the GitHub repo `JLee-Calulut/Portfolio` and branch `main`.
3. Render reads `render.yaml` and shows the service. It will prompt for the
   `sync: false` variables:

   | Variable | Value |
   |---|---|
   | `APP_KEY` | the `base64:...` from step 2 |
   | `DB_HOST` | TiDB host |
   | `DB_DATABASE` | `portfolio` |
   | `DB_USERNAME` | TiDB user (ends in `.root`) |
   | `DB_PASSWORD` | TiDB password |
   | `ADMIN_EMAIL` | your admin login email |
   | `ADMIN_PASSWORD` | a strong password (not `password`) |
   | `APP_URL` | leave blank for now, set in step 6 |

4. Click **Apply** / **Create**. The first Docker build takes ~5–10 minutes.

<details>
<summary>Manual alternative (no Blueprint)</summary>

**New +** → **Web Service** → repo → **Language: Docker** → name `portfolio` →
plan **Free** → region Singapore → health check path `/up` → add the same env
vars from `render.yaml` manually.
</details>

## 5. Verify the first deploy

Watch the **Logs** tab; the entrypoint prints config caching and migration
output. Then:

- Visit `https://<service>.onrender.com` — the portfolio should load.
- `https://<service>.onrender.com/up` should return HTTP 200.
- Admin login is at `/admin/login`.

If you see a 500, the usual causes are:
- `APP_KEY` missing/invalid → set it and redeploy.
- `DB_*` wrong, or TiDB firewall/CA issue → test from the **Shell** tab:
  `php artisan migrate:status`

### Seed the starter content (once)

The seeder creates the admin account plus projects/skills/services. Either:

- **Shell** tab: `php artisan db:seed --force`, or
- set `RUN_SEED=true` in Environment, trigger **Manual Deploy**, then set it
  back to `false` (the seeder is not fully idempotent, so don't leave it on).

## 6. Set APP_URL

Copy the real service URL (e.g. `https://portfolio-abc1.onrender.com`) into the
`APP_URL` environment variable and save. This makes generated sitemap/canonical
URLs and redirects absolute, and keeps secure cookies correct.

## 7. Change the admin password

Log in with `ADMIN_EMAIL` / `ADMIN_PASSWORD`, then change the password
immediately. The seeded default is `password` if those env vars are unset.

---

## Local Docker test (optional)

Docker isn't installed on this machine, so this couldn't be verified locally.
On a machine with Docker Desktop:

```powershell
docker build -t portfolio .
docker run --rm -p 10000:10000 --env-file .env.production portfolio
```

Then open <http://localhost:10000>. The container needs a reachable MySQL
database — SQLite is not installed in the PHP image.

---

## Render gotchas

- **Free services sleep** after ~15 minutes idle; the next visit takes 30–60
  seconds while the container boots.
- **Ephemeral disk**: `storage/` and logs are wiped on every deploy/restart.
  The database is external, so content is safe; don't store uploads locally.
- **No queue worker** runs. `QUEUE_CONNECTION=database` is harmless today
  because the contact form writes synchronously, but if you later queue mail or
  jobs, add a Background Worker service with `php artisan queue:work`.
- **Assets are baked at build time** — run `npm run build` inside the image on
  every deploy (the Dockerfile already does).
- **Do not add `php artisan route:cache`** to the entrypoint: `routes/web.php`
  contains a closure route, which cannot be cached.
- `.env` is excluded from the image by `.dockerignore`; all configuration must
  come from Render environment variables.
- Free TiDB clusters have storage/request quotas; check the dashboard if the
  site suddenly returns database errors.

---

## Known pre-existing issue (not caused by deployment)

`routes/web.php` references three controllers that do not exist anywhere in the
repo or in git history:

| Route | Missing class |
|---|---|
| `/sitemap.xml`, `/robots.txt` | `SitemapController` |
| `/calculator` | `CalculatorController` |
| `/todo` | `TodoController` |

Consequences:

- Those four URLs return **500** (`Class ... does not exist`).
- `php artisan route:list` and `php artisan optimize` fail.
- The homepage, project pages, contact form and admin panel are unaffected.

`resources/views/sitemap.blade.php` exists and expects `$paths` and `$projects`,
so the sitemap can be restored in a few lines — or the stale routes can simply
be removed. Do this before launch if SEO matters.
