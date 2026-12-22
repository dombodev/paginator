# Status

## Now

UI refresh and cleanup, plan in `plans/ui-refresh.md`, branch `feature/ui-refresh`.

## Done

- Interface refresh (step 1).
- Old images removed; paging and error-handling bugs fixed (steps 2–3).
- A fresh clone starts with `cp .env.example .env && docker compose up --build`
  on port 8009; `ops/gate.sh` runs the checks (step 4).

## Next

1. Choose what replaces the dead REST API source, or drop it.
2. README with new screenshots (step 6). Model: Sonnet, medium effort.
   Opening line: "Do step 6 of docs/plans/ui-refresh.md."
3. Step 5 (web root in `public/`, server-side page slice): each needs a yes.

## Parked

- `public/images/samples/dump-test_users.sql` is an old copy of the seed data.
- `.phpcs.xml.dist` is another project's ruleset, shadowed by `.phpcs.xml`.
- `tests/Integration/PaginatorTest.php` asserts nothing.
- An existing database volume still holds `database_user.jpg` in `avatar`;
  the cards fall back to initials.
