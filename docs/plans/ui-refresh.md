# UI refresh and cleanup

> Status: **In build**, steps 1–4 built · Branch: `feature/ui-refresh` · Written 2026-12-07

## What

Refresh everything a visitor sees and everything around the core, so the
project can sit in a public portfolio, while the hand-built core stays
recognisably the original work.

## Why now

The backend (strategy pattern over three data sources, a hand-written
paginator, phpcs/PHPStan/PHPUnit) is the part worth showing. The current
interface hides it, is not usable on a phone, and a fresh clone likely does
not start.

## The line

**Core — bug fixes only, each in its own small commit:**

- `Classes/Paginator.php`, `Classes/DataSource.php`,
  `Classes/Interfaces/DataInterface.php`
- `Api/Database.php`, `Api/Restapi.php`, `Api/DefaultData.php`
- The AJAX flow in `public/js/custom.js` (source → `initPaginator.php` →
  DOM)

**Free to redo:** views, stylesheet, images, DOM-building code, `.env.example`,
Docker build, `.htaccess`, README.

**Not doing:** router, DI container, templating engine, build step, replacing
jQuery with a framework.

## Steps

Each step is one commit (or a few), in this order.

### 1. Interface (built)

- New layout: header (name, one-line description, repo link), source
  switcher, result count ("Showing 13–24 of 88"), card grid, pagination.
- Responsive grid: 1 column on a phone, 2 on a tablet, 4 on desktop. One
  Bootstrap row with `row-cols-*` instead of JS-cloned rows and columns.
- States: nothing selected, loading (skeleton cards), empty, error.
- Cards: fixed image ratio, real `alt` text, long emails truncated with CSS
  (no hover resize). "Read more" removed: it linked nowhere.
- Initials tile when a record has no picture of its own or it fails to load.
- "Paginator state" strip printing what the PHP class returned.
- Pagination: First/Previous/numbers/Next/Last, `disabled` on the `<li>`,
  `aria-current="page"`, compact form on narrow screens.
- Bootstrap `5.3.0-alpha1` → 5.3.9, CSS only (no component needs its JS);
  jQuery 3.6.1 → 3.8.0. Both with integrity hashes.
- Source switcher is plain links, replacing the `<select>` and its redirect.
- Env values in the header are escaped with `json_encode`.
- Views become plain PHP templates with HTML instead of echoed strings.

### 2. Images and placeholders (built)

- Initials tiles from step 1 already replace `default.jpg`, `chart.jpg`,
  `database_user.jpg` and `no_image.jpg` on screen. Remove the files (unknown
  origin and licence) and the references in `DefaultData` and the seed SQL.

### 3. Core bug fixes (built)

- Active page link points to page 1 (`Paginator::getCurrentPage`, the
  commented-out TODO block).
- `page` is validated as a float, so `?page=2.5` passes.
- Database connection failure prints text and dies; return a JSON error.
- Remove the dead autoloader in `Base` (Composer already autoloads).

### 4. Env, config, Docker (built, except the Rest API source)

- `.env.example`: one name per setting, matching what the code reads
  (`APP_ASSETS_PATH` is defined twice; `APP_ENV=development` never matches
  the `'DEV'` check; `DB_*` and `MYSQL_*` overlap; `APP_TEMPLATES_PATH` is
  required by `Base` but missing).
- Dockerfile: run `composer install` so a fresh clone starts.
- Replace the dead Rest API source: `random-data-api.com` no longer resolves
  (checked 2026-12-22, its name servers refuse the query).
- Host port 8008 clashes with the `gender_names` project; make it a setting.

### 5. Architecture — each needs a yes

- Move the web root to `public/` so `Classes/`, `config/` and `.env` are not
  reachable by URL. Touches Apache config, Dockerfile, asset paths.
- Server returns only the current page instead of the whole dataset.
  Changes the JSON shape of `initPaginator.php` and the JS that reads it.

### 6. README

What it is, how to run it, new screenshots at phone and desktop width, and a
short note on what was refreshed in 2026 and what is original.

## Open decisions

| Decision | Options | Status |
|---|---|---|
| Visual direction | A "Directory" (light) · B "Console" (dark, shows paginator state) — see `mockups/ui-directions.html` | **Decided: B** (2026-12-22) |
| Rest API source | Replace with another public user API · drop the source | Open — the current one is gone |
| "Read more" | Remove · detail modal | Removed, as in mockup B; a modal can still be added |
| Web root to `public/` | Yes · No | Open |
| Server-side page slice | Yes · No | Open |

## How it gets verified

- `vendor/bin/phpunit`, `vendor/bin/phpstan`, `vendor/bin/phpcs` in the PHP
  container. The database test needs a database: confirm which one first.
- The app opened in a browser at 390, 820 and 1440 px, each of the
  three sources, first/middle/last page, and the error state.
- Fresh clone → `docker compose up --build` → page loads.
