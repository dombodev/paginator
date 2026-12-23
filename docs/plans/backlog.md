# Backlog

Open work, in order. One item is one branch and one pull request; remove an item
in the pull request that delivers it. Written 2026-12-23.

## 1. Page in SQL (needs a decision)

`Api\Database` reads every user and the endpoint slices the result in PHP.
`LIMIT`/`OFFSET` with a `COUNT` would read one page, but it changes the contract
between `Paginator` and the data sources, which is original core work.

## 2. Test the database source (needs a decision)

`Api\Database` is tested only for a failed connection. Its query and row mapping
need a separate test database, never the development one.

## Ideas (not agreed)

- Items-per-page selector.
- Search or sort.
- "Read more" detail modal on the cards.
