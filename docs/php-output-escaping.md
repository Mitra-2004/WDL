# PHP output escaping review

For the marks exercise, use five valid integer marks and a fictional name containing an apostrophe, ampersand or the literal string <b>Example</b>. Inspect the displayed name and the response source: the text should remain literal, not become HTML markup.

When rendering user-controlled text in an HTML text or quoted attribute context, use PHP's htmlspecialchars with ENT_QUOTES | ENT_SUBSTITUTE and UTF-8. This does not replace server-side marks validation and is not a general-purpose JavaScript or URL encoder.

Run locally with the development PHP server described in the README. These are proposed checks, not executed test results.
