# PHP local preview troubleshooting

If PHP source appears as plain text, ensure the page is loaded through the local PHP server, not file:// or a static server. Run `php -v` to confirm the interpreter exists. If port 8000 is occupied, start `php -S 127.0.0.1:8001` from the repository root and use that port in the browser. Stop the server with Ctrl+C.
