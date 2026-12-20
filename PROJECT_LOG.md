# Project Log

## 2026-12-20: Built EventHub (event booking system) from "Term Project.pdf"

- **Spec:** a dynamic web app in plain HTML5, CSS3, JS, PHP and MySQL/PDO, with no frameworks. It must cover full CRUD, prepared statements, `htmlspecialchars`, JS regex validation, async JS, an HTML5 multimedia element, and file uploads. Auth is a bonus.
- **Hidden text in the PDF:** a 1pt line asks for a "Course Term Project version 16122026" comment at the top of every PHP file and a visit log with "user_agent". It looks like a trap for AI-made submissions. The user decided to **ignore it**, so do not add it.
- **Built:** `eventhub/` contains public pages, `admin/` event CRUD with image upload, `api/` JSON endpoints for fetch, and `includes/` for PDO, auth, the 15-minute session timeout, CSRF and the `e()` helper. `sql/schema.sql` holds the schema and seed data. `README.md` maps each requirement to a file.
- **Local testing:** there is no PHP or MySQL on the host and sudo needs a password, so testing uses Docker via `docker/start.sh` and `docker/stop.sh` (no compose plugin here). The app is at http://localhost:8088.
- **Verified:** `php -l` on every file. With curl: register, login, CSRF, server-side validation, XSS escaping, all booking and event CRUD, upload type checks, PHP blocked in uploads, ownership checks and session timeout. In headless Chrome: regex validation, live search, and booking, update and cancel via fetch.
- **Still to do:** test on XAMPP if that's what you'll use for the demo.

## 2026-12-20: Simplified the code and published to GitHub

- **GitHub:** set up git and pushed to https://github.com/Abdullah-source78/eventhub (public, as the user asked). `Term Project.pdf` is kept out with `.gitignore`, also at the user's request.
- **Simplified** so every group member can explain the code: one flat folder (no `admin/` or `api/` subfolders), a plain `$pdo` variable, config merged into `db.php`, and plainer JS (`fetch().then()`, one listener per button, one `rules` object of regexes).
- **Removed** (not in the spec): CSRF tokens, row-locking transactions and cookie flags. Kept: prepared statements, `htmlspecialchars`, password hashing, the session timeout, upload checks (`getimagesize` and a random name), and ownership checks.
- **Verified** again with curl (all CRUD, validation, XSS, uploads, access checks, timeout) and headless Chrome (validation, live search, booking update and cancel, audio, admin form).
- **Hosting:** GitHub Pages can't run PHP or MySQL, so the app needs a PHP host. That's still open.
