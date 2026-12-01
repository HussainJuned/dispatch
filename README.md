# Dispatch

A newsroom for a small online newspaper: editors write, schedule and publish articles in a React admin, and readers get a fast, server-rendered paper.

The demo paper, **The Daily Ledger**, runs on it. Its stories, reporters and towns are invented.

**Live demo:** [dispatch.hussainjuned.com](https://dispatch.hussainjuned.com). To try the admin, open [/login](https://dispatch.hussainjuned.com/login): the demo account is filled in, so just press **Sign in**. Everything resets every night.

![The Daily Ledger front page](docs/screenshots/paper-front-page.jpg)

| Admin dashboard | Article editor |
| --- | --- |
| ![Dashboard](docs/screenshots/admin-dashboard.jpg) | ![Editor](docs/screenshots/admin-editor.jpg) |

## What it does

**For readers**
- A front page with a lead story, featured articles, the latest news, the most read, and a block per section.
- Section and topic pages, full-text search, and article pages with key points, photo credits and related stories.
- Built for phones first. The pages are plain HTML from the server, with no JavaScript framework.
- `sitemap.xml`, `robots.txt`, canonical links, Open Graph tags and `NewsArticle` structured data.

**For the newsroom**
- Articles are **draft**, **scheduled** or **published**. A scheduled article goes live on its own at its time, with no cron job: "published" means the status is published *and* the time has come.
- A rich-text editor (TipTap), a photo cropper, topics, key points, search-engine fields, and a preview that shows a draft exactly as readers will see it.
- An article list with status tabs, search, sorting and one-click "featured" and "trending" switches.
- A dashboard: what's coming up, drafts waiting, the most read, and articles per section.

## How it's built

| | |
| --- | --- |
| Server | Laravel 12, PHP 8.3, MariaDB |
| Admin | React 19 + TypeScript, Inertia.js, Tailwind CSS 4 |
| Paper | Blade templates + Tailwind CSS 4 |
| Photos | spatie/laravel-medialibrary: three WebP sizes made on upload, with a `srcset` |
| Tests | Pest (57 tests), on SQLite locally and MariaDB in CI |
| CI | GitHub Actions: Pint, Pest, Prettier, ESLint, TypeScript |

Some decisions worth a look:

- **One rule for "public".** `Post::published()` (status published, time reached) is the only way the public controllers fetch articles, so drafts and scheduled articles can't leak through a forgotten filter. See [`app/Models/Post.php`](app/Models/Post.php) and [`NewsController`](app/Http/Controllers/NewsController.php).
- **Safe article HTML.** Anyone can sign in to the demo, so article HTML is cleaned when it's saved, with Symfony's HtmlSanitizer and an allow-list of tags. Scripts, event handlers, iframes and `javascript:` links never reach the database. Photo uploads accept JPEG, PNG and WebP only (no SVG). See [`app/Support/ArticleHtml.php`](app/Support/ArticleHtml.php).
- **A public demo that stays usable.** The shared account can't change its name, email or password ([`BlockDemo`](app/Http/Middleware/BlockDemo.php)). It has a smaller upload limit and a per-visitor limit on saves. `php artisan dispatch:reset-demo` rebuilds the paper every night ([`ResetDemo`](app/Console/Commands/ResetDemo.php)).
- **Invented news stays out of search engines.** The demo sends `noindex` and a disallowing `robots.txt` by default (`DISPATCH_NOINDEX`).
- **Caching that clears itself.** The front page, section menu and sitemap are cached, and saving an article or section forgets the cache.

## Run it locally

You need PHP 8.2+, Composer, Node 22 and MySQL or MariaDB.

```bash
git clone https://github.com/HussainJuned/dispatch.git && cd dispatch
composer install
npm install
cp .env.example .env
php artisan key:generate
# create an empty database called "dispatch" (or set DB_* in .env), then:
php artisan migrate --seed      # the demo paper: 6 sections, 24 articles with photos
php artisan storage:link
npm run build
php artisan serve               # http://127.0.0.1:8000
```

Make yourself an admin with `php artisan dispatch:make-admin you@example.com` (it prints a generated password once). Set `DISPATCH_DEMO=true` to get the "try it" login and the demo safeguards.

```bash
vendor/bin/pest         # tests
vendor/bin/pint         # PHP style
npm run lint && npm run types && npm run format:check
```

## Settings

Everything specific to Dispatch is in [`config/dispatch.php`](config/dispatch.php) and can be set in `.env`: the paper's name and tagline, `noindex`, the contact address, upload limits, and the demo account and its nightly reset time.

## Photos

The demo photos come from [Wikimedia Commons](https://commons.wikimedia.org) under free licences (CC0, public domain, CC BY, CC BY-SA). Each article shows its photo's author and licence. The full list is in [`database/seeders/photos/credits.json`](database/seeders/photos/credits.json).

## Licence

[MIT](LICENSE). The photos keep their own licences, listed above.
