---
title: Adopt an existing database
weight: 10
description: Start using the Filagora packages on a database that already holds their tables, without running their create migrations.
doc_type: how-to
---

You end up with the packages installed on a database that already holds their tables, with their migrations recorded as run and no table or row changed.

## Before you start

- The packages are installed with Composer and their service providers are loaded.
- The database already holds the packages' tables. If none of a package's tables exist, run `php artisan migrate` instead.
- Laravel's `migrations` table exists, because adoption records migrations there. `php artisan migrate:install` creates it.
- You have a backup. Adoption never creates, alters or drops a table and never touches table data, but a backup costs nothing.

## Steps

1. Set the table prefix to match the tables you have. An empty prefix means the bare table names, which is how a site that predates the packages usually holds them:

   ```bash
   FILAGORA_TABLE_PREFIX=
   ```

   Leave the variable unset to use the default `filagora_` prefix.

2. Report what adoption would do, without recording anything:

   ```bash
   php artisan filagora:adopt --dry-run
   ```

   Add `--package=` and a module name (for example `--package=entitlements`) to look at one package.

3. Read each package's status:

   | Status | Meaning | What to do |
   | --- | --- | --- |
   | `adoptable` | Every table exists and matches the package's snapshot, and some migrations are not recorded yet | Go to the next step |
   | `already adopted` | Every migration is already recorded | Nothing |
   | `fresh install` | None of the package's tables exist | Run `php artisan migrate` |
   | `partly present` | Some of the package's tables exist and others do not | Find out why the others are missing, restore them, then run the dry run again |
   | `mismatch` | The tables exist but differ from what the package expects | Read the differences listed under the package and fix the database, then run the dry run again |

4. If any package is `partly present` or a `mismatch`, nothing is recorded for any package, and the command fails. Fix the differences it lists before you go on.

5. Record the migrations:

   ```bash
   php artisan filagora:adopt
   ```

## Check it worked

Run the command again. Every adopted package now reports `already adopted`. Then run the health check:

```bash
php artisan filagora:doctor
```

`php artisan migrate` no longer tries to create the adopted packages' tables.

## Related

- [Core package reference](/docs/packages/core/)
- [Add a setting](/docs/packages/core/add-a-setting/)
