# WDL — Web Development Lab

## Browser exercises

- [Student portfolio form](1.Portfolio.html): collects a name, course, gender and hobbies, then appends a row to the submitted-details table.
- [User survey form](2.Survey.html): collects a name, age, gender and interests, then appends a response row.

Open either HTML file in a modern browser. Both examples use inline CSS and JavaScript and require no backend. Submitted rows are held in the page DOM and disappear on reload. Use fictional information only.

## Manual regression checklist

1. Submit a valid fictional name with selected options; confirm exactly one row is appended and the form resets.
2. Submit a second entry; confirm the previous row remains unchanged.
3. Leave the required name empty (or age empty in the survey); confirm browser validation prevents submission.
4. Leave optional radio buttons and checkboxes unselected; confirm the corresponding cells are empty.
5. Reload the page; confirm previous entries are not persisted.

## Known security limitation

Both exercises currently assign form values to `innerHTML`. This interprets user-entered markup instead of treating it as plain text. Before hosting these examples for untrusted input, replace those assignments with `textContent` and verify that ordinary entries still display correctly and that a harmless literal string such as `<b>Example</b>` is displayed as text rather than rendered markup. This documentation does not modify the exercises or claim that the fix has been implemented.
