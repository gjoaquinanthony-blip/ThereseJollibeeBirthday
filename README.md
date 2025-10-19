# Therese Attendance - Real-time (PHP + JSON)

Package created: 2025-10-19T04:22:23.776937Z

Files:
- index.html — public attendance form (pink balloon theme)
- submit.php — receives submissions and appends to `data/attendance.json`
- view.php — public live view auto-refreshing every 8 seconds
- admin.php — admin panel to edit/delete entries (change ADMIN_PASS before use)
- data/attendance.json — storage file (initialized empty array)

Instructions:
1. Upload the folder to any PHP-capable hosting (XAMPP/WAMP, or web host).
2. Ensure `data/attendance.json` is writable by the webserver (chmod 664 or 666 if needed).
3. Change the admin password in `admin.php` (the constant ADMIN_PASS).
4. Open `index.html` to let guests submit. `view.php` shows live responses.

No external database required. This is intentionally minimal for small events.

