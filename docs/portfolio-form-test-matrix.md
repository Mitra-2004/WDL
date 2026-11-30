# Student portfolio form test matrix

Open 1.Portfolio.html locally. Use fictional data.

| Case | Expected |
| --- | --- |
| Name only | One row, three empty optional cells |
| Two selected hobbies | Both hobby names appear in the fourth cell |
| Submit two different names | Two rows remain in submission order |
| Name containing literal <b>Example</b> | Literal text, not an HTML element |
| Empty required name | Browser blocks submission |
| Reload | Submitted rows disappear |

After each valid submission, inspect that radio buttons and checkboxes reset. These are expected behaviors from the current implementation, not executed test results.
