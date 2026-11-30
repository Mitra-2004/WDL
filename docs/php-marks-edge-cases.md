# Marks calculator validation checklist

The current PHP exercise trusts POST input beyond the browser's form controls. Before exposing it outside a local lab, validate the following server-side:

| Input | Expected safe behavior |
| --- | --- |
| Five integers 0, 25, 50, 75, 100 | Total 250; average 50.00 |
| Empty marks array | Reject before dividing by count |
| Missing marks field | Reject without undefined-key warning |
| Four or six marks | Reject; exactly five required |
| Non-integer or out-of-range mark | Reject rather than silently casting |
| Name containing ampersand | Display literal name; count original characters, not escaped entities |

Calculate on validated raw inputs and escape at HTML output time. These are proposed checks, not claims that the current exercise passes them.
