# Database and browser checks

Use a disposable dailyexpense database and two new demo accounts.

1. Register and log in. A second registration with the same email must be refused.
2. Add 12.50, edit to 13.25, reload and confirm the cents remain.
3. Submit a negative amount, a nonexistent date or a modified category request; validation must refuse it.
4. While logged into account B, request account A's edit/delete URL. It must return 404 and not change A's data.
5. Change password with a wrong current value or mismatching confirmation; neither should update it. A valid change must allow the new password at next login and reject the old one.
6. Submit a POST without the CSRF hidden field; it must return 403.
7. Save a name containing `<b>demo</b>`; it must be shown as text, not formatted HTML.
8. Report from January 31 to March 1; the monthly report must include February. Reverse the dates; it must be rejected.
9. Use the sign-out confirmation form. The old session must no longer open protected pages.

These are manual acceptance checks, not a claim that an automated browser/database suite already ran.
