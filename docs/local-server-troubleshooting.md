# PHP local server troubleshooting

Run `php -v` to confirm PHP is installed, then run `php -S 127.0.0.1:8000` from the repository root. Visit `/17.Students_Marks.php` on that server rather than opening the file directly. If port 8000 is occupied, use 8001 in both the command and browser URL. A 404 usually indicates the wrong working directory or filename. Stop the server with Ctrl+C. Keep the development server bound to localhost.
