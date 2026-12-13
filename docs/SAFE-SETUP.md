# Safe project setup

These steps are for the Laravel application only. Keep `legacy/` as an archive.
Never point local development or automated tests at the database containing live Verkoop data.

## Initial setup

1. Install PHP 8.2+, Composer, Node.js, and npm.
2. Run `composer install`.
3. If `.env` does not already exist, copy `.env.example` to `.env`. Configure a dedicated local MySQL database and a least-privilege database user. Do not copy production credentials into the repository.
4. Run `npm install` and `npm run build` if frontend assets are needed.
5. Keep `.env` out of Git. In production, set `APP_ENV=production` and `APP_DEBUG=false`.

## APP_KEY

For a new environment only, generate a key if `APP_KEY` is blank:

```powershell
php artisan key:generate
```

Keep the key stable after the application is in use. Do not run this command on an
existing environment: replacing the key can invalidate sessions and encrypted data.

## Verify the database target

Before any database operation, check the intended `DB_CONNECTION`, host, port, and
database name in the local environment without sharing credentials. Then run:

```powershell
php artisan db:show
```

Confirm that the reported connection is the intended local or staging database.
Do not continue if the target is unclear. Treat command output as operational
information and do not publish it.

## Backup before a migration

Obtain approval for the schema change and target database first. Create a backup
outside the repository, using a secure credential prompt or protected MySQL
option file rather than putting a password in the command:

```powershell
mysqldump --host=YOUR_DB_HOST --user=YOUR_DB_USER --password --single-transaction --routines --triggers --events --result-file="D:\secure-backups\verkoop-YYYYMMDD-HHMM.sql" YOUR_DB_NAME
```

Ensure the backup file is present and non-empty, protect access to it, and verify
that it can be restored into a separate test database. `--single-transaction`
provides a consistent snapshot for transactional tables such as InnoDB.

## Run migrations manually

Review the migration and confirm the target database and verified backup before
proceeding. Only after explicit approval, run:

```powershell
php artisan migrate
```

Review Laravel's target/production confirmation carefully. Do not add `--force`
to routine setup commands. Do not run migrations against the live Verkoop
database without a separately approved deployment step.

Never run `migrate:fresh`, `migrate:refresh`, `db:wipe`, or any database reset
command against a database containing Verkoop data. Do not run seeders against
that database unless the data change has been separately reviewed, backed up,
and approved.

## Run tests in isolation

The PHPUnit configuration forces the test environment to SQLite `:memory:`,
with array cache/session and a synchronous queue, even when the shell has
different database environment variables:

```powershell
composer test
```

Keep the in-memory database settings in `phpunit.xml`. Do not change the test
connection to the active MySQL database.
