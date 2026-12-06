# Roll&Rock Tests

All contact strings and passwords in this test tree and the model factories are
synthetic test fixtures. They are not credentials for an account in this source
package. No user is provisioned by the application seeders.

This copied test suite has not been executed during source-only packaging; install
its own dependencies before attempting the commands below.

## Safe Execution

Run the business/unit suite:

```sh
vendor/bin/phpunit --testsuite Unit
```

`phpunit.xml` forces SQLite in-memory. `CreatesApplication` overrides cached
database configuration as well. Never point tests at a local working database
or production. Tests using model fixtures create only their own in-memory tables;
they do not execute production seeders or provision developer credentials.

## Coverage

- UserPolicy: all permissions across roles 1-6 and unknown roles; master-admin flag.
- Sales order accounting: unpaid, partial, paid, overpaid, refunds, decimals,
  payment categories, cross-order isolation, and customer deposit balance.
- Sales order workflow: item totals, canceled items, shipping/insurance,
  remaining balance, and confirmed down payment preservation.
- Developer operations: paid/canceled toggles and latest payment deletion ordering.
- Stock status: lost, damaged, expired, and entry mistake in both warehouses;
  quantity, status, and warehouse validation.
- Stock export: active products, search/category/brand/zero-stock filters,
  leading-zero and long UPC values, and summary totals.
- Purchase orders: scoped deletion of header and items.
- JKT receiving: scans, autocomplete, plus/minus, absolute quantity, manual
  receiving, orphan repairs, valid box preservation, pagination, server-only
  state, bulk inserts/deletes, and empty-receiving deletion guards.

These are unit/component tests, with some focused SQLite integration tests.
Model fixtures intentionally do not validate the production migration history,
foreign-key constraints, MySQL concurrency, or browser behavior.

## Outstanding Feature Suite

```sh
vendor/bin/phpunit --testsuite Feature
```

The inherited Jetstream feature suite currently fails on MySQL-specific
migrations (SQLite cannot drop foreign keys via the existing migration), and
contains assumptions about default email login/features that differ from Roll&Rock.
These failures are not skipped or hidden. A dedicated disposable MySQL test
database and updated authentication fixtures are needed for that suite.

## Remaining Coverage

This is not exhaustive application coverage. Additional integration/browser tests
are needed for full sales-order creation/cancellation, payment confirmation and
deposit application, packing/shipping, US receiving, pulling-stock allocation,
all report exports, remember-me persistence, developer route authorization, and
concurrent receiving against MySQL. No claim of 100% coverage is made.
