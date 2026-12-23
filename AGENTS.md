# Data Paginator

One hand-written PHP paginator over three data sources (REST API, MySQL,
generated rows). A public portfolio project: the core dates from 2023 and stays
recognisably the original work.

> Source of truth for AI coding agents on this repo; `CLAUDE.md` only imports it.
>
> This repo is **public**. Keep private project names, personal notes and
> credentials out of every file, commit message and pull request. For the same
> reason the owner's shared rule files are not copied into `.claude/rules/`;
> the rules needed here are under "Working rules".

## Documentation map

| File | What it holds |
|---|---|
| `docs/STATUS.md` | Where things stand — read first |
| `docs/plans/backlog.md` | Open work, in order |
| `docs/decisions/` | Why, one file per decision |
| `docs/plans/ui-refresh.md` | The finished 2026 refresh and its decisions |
| `README.md` | What the project is and how to run it |

## Stack

PHP 8.2 with no framework, MySQL, Apache, Bootstrap 5 (CSS only), jQuery, Docker
Compose. PHP_CodeSniffer (PSR-12), PHPStan level 6, PHPUnit 11.

No router, DI container, templating engine, front-end build step or JavaScript
framework: showing hand-written code is the point.

## How a request flows

1. `public/index.php` renders the views in `resources/views/`.
2. `public/js/custom.js` posts the page URL and source name to
   `public/api/initPaginator.php`. For the REST source, the browser fetches the
   records from randomuser.me first and posts them along.
3. The endpoint builds `Classes\DataSource` → `Api\{Restapi,Database,DefaultData}`,
   passes it to `Classes\Paginator` and returns the links, the page numbers and
   `page_data`. Each source searches and sorts through `filter()` and returns one page
   through `getPage()`; the database does both in SQL.
4. `custom.js` builds the cards and the pagination from that JSON.

## Requirements

| Needs | Pin | Check | If missing — local | If missing — cloud |
|---|---|---|---|---|
| Docker with Compose | v2 | `docker compose version` | install or start Docker | stop and report: the gate needs it |
| PHP | 8.2 (`Dockerfile`) | in the app image | — | — |

## Commands

```bash
cp .env.example .env            # first time only
docker compose up --build       # http://localhost:8009 (APP_PORT in .env)
ops/gate.sh                     # composer audit, phpcs, PHPStan, PHPUnit
```

There is no hosted CI: `ops/gate.sh` is the only automated check. It runs in
throwaway containers, with its own MySQL server for the database tests, and never
touches the development database.

## Gotchas

- The app container has no source mount. A code change shows in the browser only
  after `docker compose up --build`.
- `.env` is not in git, so a renamed or moved setting breaks existing copies: compare
  it with `.env.example` first when the page loads but every source fails.
- `_mysql/*.sql` seeds the database only when its volume is first created.
- `origin` fetches from GitHub and pushes to both GitHub and a GitLab mirror.
  Pull requests are merged on GitHub, so the mirror's `main` falls behind until
  the owner updates it.
- The paginator uses only the `dataSource`, `page`, `perPage`, `search` and `sort`
  query parameters and drops the rest. Allowed values: `Paginator::PAGE_SIZES` and
  `Paginator::SORTS`.
- Search and sort exist twice: in SQL (`Api\Database`) and in PHP
  (`Classes\RecordQuery`). Change both, and both tests.

## Working rules

- Core classes (`Classes/`, `Api/`) and the AJAX flow: bug fixes only, each in
  its own small commit, unless the owner agreed to a design change.
- One backlog item, one branch (`type/short-slug`), one pull request.
- Never push to `main`, force-push or merge a pull request. `.githooks/pre-push`
  and `.claude/settings.json` enforce this.
- A local session commits and pushes only after the owner approves.
- Ask before changing the database schema, the endpoint's JSON shape, Docker or
  Compose files, or adding a dependency. Never delete the database volume.
- Run `ops/gate.sh` before every handover and report its result. Check a visible
  change in the browser at phone, tablet and desktop width.
- Each pull request updates `docs/STATUS.md` as it should read after the merge.
