# Status

> Snapshot, rewritten by every pull request as it should read after the merge.
> Last updated: 2026-12-23.

## Now

The 2026 refresh (`plans/ui-refresh.md`) is finished. Work now follows
`plans/backlog.md`, one item per pull request.

## Done

- Agent setup: `AGENTS.md`, permission rules, a pre-push hook and the backlog.
- Links with extra query parameters (`utm_source`, `fbclid`) open normally.
- An empty source is one empty page, without a link to page -1.
- The paginator is tested on first, middle, last and single pages.
- README screenshots show the page sizes, search and sort.
- Every source can be searched by name or email and sorted by name.
- Visitors can choose 12, 24 or 48 records per page (`perPage` in the URL).
- The database source reads one page with `LIMIT`/`OFFSET`, tested against a
  throwaway MySQL server in `ops/gate.sh`.
- The old SQL dump and the unused `.phpcs.xml.dist` are gone.

## Next

- **Step:** decide on the last idea in the backlog; nothing else is open.
- **Read:** `docs/plans/backlog.md`
- **Model:** Sonnet, medium effort.
- **Opening line:** "Plan <idea> from docs/plans/backlog.md."

## Owner's setup

- Branch protection on `main` is off (GitHub → Settings → Branches).

## Parked

- An existing database volume still holds `database_user.jpg` in `avatar`;
  the cards fall back to initials.
