### Fixed

- When a column name starts with `update`, `join` or `from`, such as `updated_at`, the span name and
  `db.collection.name` now use the table, as in `SELECT users`, instead of part of the column name, as in
  `SELECT d_at`.
- For a query that starts with `UPDATE`, the span name and `db.collection.name` now include the table, as in
  `UPDATE users`, instead of the span being named `UPDATE` with no `db.collection.name`.
