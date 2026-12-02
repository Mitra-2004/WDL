# Local PHP troubleshooting

- Run `php -v` to check that the CLI is installed.
- Start `php -S 127.0.0.1:8000` from the repository root.
- Open `http://127.0.0.1:8000/17.Students_Marks.php`, not a `file://` URL.
- If the port is occupied, use 8001 in both the command and URL.
- If the page returns 404, check the working directory and exact filename.
- Run `php -l 17.Students_Marks.php` to check syntax without executing it.
- Stop the development server with Ctrl+C. Do not expose it to the public network.
