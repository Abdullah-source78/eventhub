# EventHub: Event Booking System

Course term project: a dynamic, data-driven web application built with plain
HTML5, CSS3, JavaScript, PHP and MySQL (no frameworks or libraries).

Users browse upcoming campus events, search them live, and book, change or cancel seats.
Admins create, edit and delete events, with an image upload for each.

## Run it with XAMPP

1. Copy the `eventhub` folder into `C:\xampp\htdocs\` (or `/opt/lampp/htdocs/`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin (http://localhost/phpmyadmin), go to **Import**, and import `eventhub/sql/schema.sql`.
   It creates the `eventhub` database, its tables and some sample data.
4. Open http://localhost/eventhub/

XAMPP notes: the `pdo_mysql` and `fileinfo` PHP extensions must be enabled (they are by default in XAMPP).
On Linux or macOS, make `uploads/` writable by the web server (`chmod 777 uploads`).

The database login is in `includes/config.php`. It defaults to the XAMPP account (`root` with no password).

## Run it with Docker (alternative)

From the folder above `eventhub`:

```
docker/start.sh          # then open http://localhost:8088
docker/stop.sh           # stop
docker/stop.sh --reset   # stop and wipe the database (reloaded from schema.sql on next start)
```

## Sample accounts

| Role  | Email               | Password  |
|-------|---------------------|-----------|
| Admin | admin@eventhub.test | Admin@123 |
| User  | sara@eventhub.test  | User@1234 |

You can also create a new user account on the **Sign up** page.

## Folder structure

```
eventhub/
├── index.php            Home: welcome audio + live event search
├── event.php            Event details + booking form
├── my_bookings.php      User's bookings (update / cancel)
├── register.php         Sign up
├── login.php / logout.php
├── admin/
│   ├── index.php        List all events (admin)
│   ├── event_form.php   Create + edit event, image upload
│   └── event_delete.php Delete event
├── api/                 JSON endpoints called by JavaScript fetch()
│   ├── events.php       Search events
│   ├── book.php         Create booking
│   ├── booking_update.php
│   └── booking_delete.php
├── includes/
│   ├── config.php       Settings (database, timeout, uploads)
│   ├── db.php           PDO connection
│   ├── auth.php         Sessions, timeout, login checks
│   ├── functions.php    e() = htmlspecialchars, CSRF, validation regexes
│   └── header.php / footer.php
├── css/style.css        Our own stylesheet
├── js/
│   ├── validation.js    Regex form validation (all forms)
│   ├── events.js        Live search (fetch)
│   ├── booking.js       Book without page reload (fetch)
│   ├── bookings.js      Update/cancel without page reload (fetch)
│   └── admin.js         Delete confirmation
├── assets/media/welcome.wav
├── uploads/             Event images (PHP execution blocked by .htaccess)
└── sql/schema.sql       Tables + sample data
```

## Where each requirement is met

| Requirement | Where |
|---|---|
| Valid HTML5 structure | `includes/header.php` (doctype, `header`, `nav`, `main`, `footer`), `article`, `section`, `figure`, `time` |
| User-friendly forms | Sign up, log in, booking and event forms, each with labels, hints and inline error messages |
| HTML5 multimedia | `<audio controls>` on the home page (`index.php`) |
| External CSS | `css/style.css` (responsive, with no inline styles) |
| Async JS + DOM | `js/events.js` (live search), `js/booking.js` (booking), `js/bookings.js` (update and cancel) |
| JS regex validation | `js/validation.js`. Every `form[data-validate]` is checked before it is submitted. |
| PHP: database, uploads, validation | All pages. Uploads are in `admin/event_form.php` (size limit, real file type checked with `finfo`, random file name). |
| Full CRUD with PDO | **Events:** create/update `admin/event_form.php`, read `index.php` and `api/events.php`, delete `admin/event_delete.php`. **Bookings:** `api/book.php`, `my_bookings.php`, `api/booking_update.php`, `api/booking_delete.php` |
| Prepared statements | Every query that uses input goes through `db()->prepare()` and `execute([...])` |
| `htmlspecialchars()` | The `e()` helper in `includes/functions.php` escapes all output. The API escapes text before sending JSON. |
| Bonus: authentication | `password_hash()`/`password_verify()`, `session_regenerate_id()` on login, a 15-minute inactivity timeout in `includes/auth.php`, and logout |

Extra security: CSRF tokens on every POST, users can only change their own bookings,
admin pages check the role, and the session cookie is HttpOnly.

**Note on sanitizing:** input is validated (regexes and length checks) when it arrives and stored as typed.
It is escaped with `htmlspecialchars()` when it is printed. Escaping only at output means text such as `Tom & Jerry`
is never double-escaped into `Tom &amp;amp; Jerry`.
