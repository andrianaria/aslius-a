# Roll&Rock

Roll&Rock is a PHP business application for purchase orders, sales orders,
inventory, two-warehouse receiving and stock transfers, packing labels, payments,
deposits, refunds, and operational/accounting reports. The repository name
`aslius-a` is only the technical repository slug.

This is a sanitized source-only copy of an existing privately developed application,
including its current application changes and business tests. It has not been
ported to another language. The copy contains no production database, accounts,
credentials, uploads, logs, dependency installation, or compiled frontend build.
It is not a ready-to-run isolated assessment environment and no program eligibility
or complete runtime validation is claimed.

## Runtime prerequisites

- PHP 8.1 compatible with the pinned Composer dependencies.
- Composer 2 and the dependencies pinned by `composer.lock`.
- A separate, disposable local MySQL database and a locally provisioned database user.
- PHP extensions required by Laravel/Excel/PhpSpreadsheet, including PDO MySQL,
  ctype, curl, dom, fileinfo, gd, iconv, libxml, mbstring, simplexml, tokenizer,
  xml, xmlreader, xmlwriter, zip and zlib. PDO SQLite is also needed for unit tests.
- Node.js/npm compatible with Vite 4 and the pinned frontend dependencies.
- Writable `bootstrap/cache` and `storage` scaffold directories.

These are actual runtime requirements; the source does not silently substitute an
in-memory demonstration for the PHP/MySQL application. Dependency downloads and
runtime provisioning must be available before attempting setup.

## Local setup starting point

Work only against a new local database. Review configuration before executing
application commands. This source copy has not run Composer/npm installation,
migrations, application startup, or database-dependent tests.

```sh
cp environment.example .env
composer install
npm ci
php artisan key:generate
# Configure .env with your disposable local database credentials first.
php artisan migrate
npm run build
php artisan serve --host=127.0.0.1
```

`environment.example` contains only empty credentials and local endpoints. No `.env`
file is distributed. Default mail uses the non-delivering `array` transport. Export
sender/recipient information can be supplied locally with `ROLLROCK_INVOICE_SENDER`
and `ROLLROCK_INVOICE_RECIPIENT`. Payment instructions are empty by default; set
`ROLLROCK_PAYMENT_INSTRUCTIONS` locally if needed. No bank account is distributed.

The seeders contain synthetic merchant/warehouse/catalog fixtures and no login
accounts. `UserSeeder` deliberately does nothing. The developer-role migration
adds only a role, never a user or password. Provision your first local account
explicitly after reviewing the current user schema, role policy, and authentication
flow; no shared administrator password exists in this repository. Do not treat
`migrate --seed` as an unattended turnkey setup: historical seeders/schema assumptions
still require integration review.

## Existing tests and verification limits

```sh
vendor/bin/phpunit --testsuite Unit
vendor/bin/phpunit --testsuite Feature
```

The unit/business suite uses forced SQLite `:memory:` and fixture tables. It covers
order accounting, receiving, stock status/export, permissions, workflows, and filter
persistence. Fixtures and factory passwords are explicitly synthetic test inputs,
not distributed account credentials. See `tests/README.md` for coverage and limits.

The inherited feature suite needs adaptation: historical migrations include
MySQL-specific foreign-key operations, while tests default to SQLite; some Jetstream
authentication assumptions also differ from this application's username login.
Migration history, full browser workflows, concurrency, exports, and new frontend
package integration need fresh verification in a disposable environment. Passing
standalone syntax checks does not establish that the application runs end to end.

## Source package and provenance

Business PHP, Blade templates, routes, migrations, configuration, lockfiles, test
support, and current business tests are retained. Private runtime directories,
operational database scripts, media uploads, old branded assets, dependency trees,
compiled builds, and workflow/instruction metadata are omitted. Only empty writable
directory placeholders remain under `storage` and `bootstrap/cache`.

Application branding is Roll&Rock, including generated order/barcode prefixes and
invoice headers. New Roll&Rock PNG branding is included for application, label
and packing-list wordmarks. A local SVG illustration replaces earlier product images;
procedural feedback tones replace recordings. Fonts use the operating system.
Frontend libraries are declared package dependencies rather than CDN scripts.
No production or external service is required by the sample local configuration.

The root MIT license applies to the owner's application code. Inherited framework
scaffolding and installed dependencies retain their original notices and licenses;
see `THIRD_PARTY_NOTICES.md` and `LICENSES/laravel-MIT.txt`. This rebranding does not
assert sole authorship of framework code or dependencies.
