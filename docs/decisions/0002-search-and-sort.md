# 0002 — Each data source searches and sorts itself

**Status:** Decided, 2026-12-23

## Decision

`DataInterface` gains `filter(search, sort)`. The database answers with `LIKE` and
`ORDER BY`; the two in-memory sources share `Classes\RecordQuery`. Both follow the same
rules: a match anywhere in the full name or the email, ignoring case and accents.

The choices live in the `search` and `sort` query parameters. The endpoint's JSON is
unchanged.

## Consequences

- The rules exist twice, in SQL and in PHP, and each has its own tests.
- `LIKE '%text%'` cannot use an index, so it reads the whole table. That is fine for this
  data; a large table would need a full-text index.
- PHP removes accents through HTML entity names, because the image has no `intl`
  extension. It covers Latin letters; other scripts match and sort as they are written.
- The connection now uses `utf8mb4`, so a search may contain any character.
