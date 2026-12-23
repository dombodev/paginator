# 0001 — Each data source returns one page

**Status:** Decided, 2026-12-23

## Problem

`Api\Database` loaded every user on each request and the endpoint kept 12 of them.

## Decision

`DataInterface` asks a source for one page, `getPage(offset, limit)`, and a total,
`getDataSize()`. The database answers with `LIMIT`/`OFFSET` and `COUNT(*)`; the two
in-memory sources slice their array. `Paginator::getCurrentPageData()` replaces
`getDataSourceData()`. The endpoint's JSON is unchanged.

## Consequences

- This changes the 2023 contract between the paginator and its sources, on purpose.
- A database request runs two small queries instead of one that grows with the table.
- `OFFSET` still walks past the skipped rows, which only matters on very large
  tables. Keyset paging would avoid it but cannot jump to a page number.
- For the REST source the browser still posts the whole set to the server.
