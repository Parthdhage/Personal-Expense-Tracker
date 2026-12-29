# Personal Expense Tracker

A PHP/MySQL learning app for recording expenses and viewing category/date reports. **This is a fork of [EbeyJoeRegi/Personal-Expense-Tracker](https://github.com/EbeyJoeRegi/Personal-Expense-Tracker)**. The original UI and license attribution are retained. The account, validation and query cleanup below are later maintenance changes; do not present the entire upstream project as original work.

## Run locally

Use PHP 8.2+ with mysqli and MySQL/MariaDB (a local XAMPP setup is suitable).

1. Clone `https://github.com/Parthdhage/Personal-Expense-Tracker.git` into your local web root.
2. Create a database named dailyexpense and import PersonalExpenseTracker.sql.
3. Copy config.local.example.php to config.local.php and set local connection values. That file is ignored by Git.
4. Start Apache/MySQL and open the project folder in your browser. Alternatively run `php -S 127.0.0.1:8080` from the repository and open that address.
5. Register your own demo account. Add 12.50 as an expense, edit it, generate a report and delete it.

The inherited SQL includes sample accounts/expenses. Create your own account rather than relying on shared demo passwords. Existing installations must back up their database and run migrations/001_account_and_money_fields.sql once; do not run it again on the updated fresh schema. Resolve duplicate emails before adding the unique constraint.

## Changes in this fork

- Parameterized account and expense writes and date-report filters.
- PHP password_hash/password_verify, with a legacy MD5 verification path that upgrades an old hash after a successful login.
- A working current-password/confirmation update flow, regenerated login sessions and POST form CSRF checks.
- Escaped displayed user values, validated positive two-decimal expense amounts and real calendar dates, and user-scoped edit/delete queries.
- DECIMAL money values, DATE expense dates, longer password storage and unique account email.
- Removed the unused upload handler that referenced a missing schema field. Profiles use a static avatar; image upload is not an implemented feature.
- Corrected report month iteration so month-end starting dates do not skip a month.

## Check

```sh
php tests/helpers_test.php
```

Also syntax-check PHP files and manually verify registration, login, password change, expense edit/delete and reports against a fresh database. See [the manual checks](tests/MANUAL.md) and [change explanation](docs/CHANGES.md). Helper tests do not replace database integration tests.

This remains a local learning app. Production hosting, password recovery, login rate limiting, backups and auditing are outside its current scope.

![Original dashboard](uploads/Home-Page.png)

Login failures now trigger a capped session-local backoff. This is only a lightweight local mitigation, not distributed brute-force protection; production hosting needs shared account/IP rate limits. The expense list now uses a bound user ID. Existing MD5 demo hashes are still migrated at successful login; reset or remove remaining legacy accounts before deploying publicly.
