# Changes and explanation

Start by explaining that this is an upstream fork. The work here is maintenance of account and expense flows, not authorship of the original dashboard.

Prepared statements send SQL with placeholders separately from values, so a quote in a name or category cannot become SQL syntax. `e()` escapes text before it goes into HTML; that solves a different problem from SQL escaping. POST forms include a session token so a request must come from a form loaded in the same session.

Passwords now use PHP's password hashing API instead of MD5. Legacy demo hashes are checked only for migration; after a correct login they are replaced by a new hash. The column is 255 characters to avoid truncation. Password change verifies the old password, validates and compares the new one, then updates the hash.

Each edit/delete query includes both the expense ID and the current session user ID. This prevents one signed-in user from editing another user's expense by changing a URL. Amounts are decimal values and dates are DATE columns. Profile pictures were not actually wired up; the broken dormant handler was removed and the UI explicitly uses a static avatar.

To demonstrate, follow tests/MANUAL.md with two disposable accounts. The helper test covers validation/hash/token primitives; the MySQL and browser flow needs its own acceptance run. This cleanup used coding-assistant help; understand the helpers and query boundaries before explaining them.
