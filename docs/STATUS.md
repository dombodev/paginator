# Status

## Now

UI refresh and cleanup, plan in `plans/ui-refresh.md`. All six steps are done.

## Done

- Interface refresh (step 1).
- Old images removed; paging and error-handling bugs fixed (steps 2–3).
- A fresh clone starts with `cp .env.example .env && docker compose up --build`
  on port 8009; `ops/gate.sh` runs the checks (step 4).
- REST API source moved to `randomuser.me`.
- README rewritten with desktop and phone screenshots (step 6).
- `public/` is the web root and the server returns one page of records (step 5).
  An existing `.env` needs `APP_ASSETS_PATH=` and `API_HOME_URL="/api/"`.

## Next

Nothing planned.

## Parked

- `public/images/samples/dump-test_users.sql` is an old copy of the seed data.
- `.phpcs.xml.dist` is another project's ruleset, shadowed by `.phpcs.xml`.
- `tests/Integration/PaginatorTest.php` asserts nothing.
- An existing database volume still holds `database_user.jpg` in `avatar`;
  the cards fall back to initials.
