# WDL — Web Development Lab

## Browser exercises

- [Student portfolio form](1.Portfolio.html): collects a name, course, gender and hobbies, then appends a row to the submitted-details table.
- [User survey form](2.Survey.html): collects a name, age, gender and interests, then appends a response row.

Open either HTML file in a modern browser. Both examples use inline CSS and JavaScript and require no backend. Submitted rows are held in the page DOM and disappear on reload. Use fictional information only.

## PHP exercise

[Student marks](17.Students_Marks.php) requires PHP rather than opening the file directly in a browser. From the repository root, run `php -S 127.0.0.1:8000` and open `http://127.0.0.1:8000/17.Students_Marks.php`. Enter five marks between 0 and 100. For marks 10, 20, 30, 40 and 50, the expected total is 150 and average is 30.00. The built-in PHP server is for local development only.

## Manual regression checklist

1. Submit a valid fictional name with selected options; confirm exactly one row is appended and the form resets.
2. Submit a second entry; confirm the previous row remains unchanged.
3. Leave the required name empty (or age empty in the survey); confirm browser validation prevents submission.
4. Leave optional radio buttons and checkboxes unselected; confirm the corresponding cells are empty.
5. Reload the page; confirm previous entries are not persisted.

## Safe form rendering

Both exercises now assign submitted values using `textContent` rather than `innerHTML`. Verify that ordinary entries still display correctly and that a harmless literal string such as `<b>Example</b>` appears as text rather than rendered markup. This protects these table-cell assignments; it is not a comprehensive security audit. Browser regression checks have not yet been run.

## Additional manual QA

- [Keyboard accessibility](docs/form-accessibility-checks.md)
- [Marks calculation boundary cases](docs/marks-boundary-checks.md)

## Input validation

- Portfolio and survey names are trimmed; whitespace-only names are rejected.
- Survey age accepts whole numbers from 0 to 120. Check both endpoints, negative values, fractional values and 121.
- The PHP exercise validates the name and exactly five integer marks on the server, even when browser validation is bypassed. Try a missing marks field, four marks, six marks and a mark of 101; each should produce a validation message instead of results.
- Selected hobbies and interests are displayed as comma-separated values.
- These are expected behaviors for manual verification, not a record of completed test runs.

See [form state regression cases](docs/form-state-checks.md) for repeated submission and selection-reset checks.

For PHP setup errors, see [local server troubleshooting](docs/local-server-checks.md).

For output encoding checks, see [PHP output escaping](docs/php-output-escaping.md).

For responsive layout and zoom checks, see [narrow viewport review](docs/mobile-form-review.md). For persistence behavior, see [browser reload checks](docs/browser-reload-check.md).

## Numeric input caveat

HTML number controls can accept scientific notation in some browsers. When reviewing whole-number fields, test `1e2`, `1.5` and an empty value; verify the parsed number and server-side rules rather than relying on the keyboard or input appearance alone.
