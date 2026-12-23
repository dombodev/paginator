<div align="center">
  <img src="public/images/wrench_favicon.png" alt="" width="80" height="80">
  <h1>Data Paginator</h1>
  <p>One paginator, three data sources. Hand-written PHP, no framework.</p>
</div>

![The paginator on a desktop screen: page 2 of 8 of the REST API source, sorted by name](public/images/samples/desktop-rest-api.png)

<p align="center">
  <img src="public/images/samples/phone-database.png" alt="The paginator on a phone: the database source searched for outlook, 18 results" width="300">
</p>

## What it does

The same `Paginator` class pages through records from three sources, each behind
one interface (`Classes/Interfaces/DataInterface.php`):

| Source | Class | Records come from |
|---|---|---|
| REST API | `Api\Restapi` | [randomuser.me](https://randomuser.me/) |
| Database | `Api\Database` | MySQL, seeded from `_mysql/` |
| Default | `Api\DefaultData` | Dummy rows generated in PHP |

Every source can be searched by name or email and sorted by name, ignoring case and
accents. The database does it in SQL, the other two in PHP.

A panel under the pagination prints what the class returned for the current page.
The server sends only the records of the requested page (12, 24 or 48 at a time),
and the database source reads only those rows.

**Built with:** PHP 8.2, MySQL, Bootstrap 5, jQuery, Docker.

## Run it

You need Docker with Compose.

```bash
git clone https://github.com/dombodev/paginator.git
cd paginator
cp .env.example .env
docker compose up --build
```

Open http://localhost:8009/. If the port is taken, change `APP_PORT` in `.env`.
The REST API source needs internet access.

### Updating an older copy

If every source says "Couldn't load this page", your `.env` is from before `public/`
became the web root. Set these two values as in `.env.example`, then run
`docker compose up --build` again:

```
APP_ASSETS_PATH=
API_HOME_URL="/api/"
```

### Without Docker

You need PHP 8.2+, Composer, MySQL 8 and Apache.

1. Run `composer install`.
2. Create a database and import the `.sql` file from `_mysql/`.
3. Copy `.env.example` to `.env`. Set the `DB_*` values and point
   `APP_TEMPLATES_PATH` at your copy of `resources/views`.
4. Serve `public/` as the web server's document root, with `mod_rewrite` enabled
   and `.htaccess` allowed.

## Quality checks

```bash
./ops/gate.sh
```

Runs `composer audit`, PHP_CodeSniffer, PHPStan and PHPUnit inside the app image.
The database tests use a throwaway MySQL container, not the app's database.

## Original work and the 2026 refresh

The project dates from January 2023. The core is still that work: the data source
strategy, the hand-written paginator and the AJAX flow between them.

In 2026 it was refreshed around the core:

- a new responsive interface with loading, empty and error states;
- page sizes, search and sort for every source;
- `public/` as the only web-served directory, and one page of records per request,
  read from the database with `LIMIT` and `OFFSET`;
- fixes for paging and error-handling bugs;
- a Docker setup that starts from a fresh clone, and updated dependencies;
- randomuser.me in place of a REST API that no longer exists.
