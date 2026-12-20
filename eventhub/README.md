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

On Linux or macOS, make `uploads/` writable by the web server (`chmod 777 uploads`).

The database login is at the top of `includes/db.php`. It defaults to the XAMPP account (`root` with no password).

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

## How the code is organised

Every page is in the main `eventhub/` folder. Each page starts with `require_once 'includes/auth.php';`,
which starts the session, connects to the database (`$pdo`) and loads the helper functions.

```
eventhub/
├── index.php            Home: welcome audio + event list with live search
├── event.php            One event + booking form
├── my_bookings.php      The user's bookings (update / cancel buttons)
├── register.php         Sign up
├── login.php            Log in
├── logout.php           Log out
├── admin.php            Admin: list of all events
├── event_form.php       Admin: add or edit an event (with image upload)
├── delete_event.php     Admin: delete an event
│
│   Files that JavaScript calls with fetch() (they answer with JSON):
├── search_events.php    Search events
├── book.php             Book seats
├── update_booking.php   Change seats
├── delete_booking.php   Cancel a booking
│
├── includes/
│   ├── auth.php         Session, 15-minute timeout, login checks
│   ├── db.php           Database connection (PDO)
│   ├── functions.php    Helpers: e() = htmlspecialchars, messages, regexes
│   ├── header.php       Top of every page (menu)
│   └── footer.php       Bottom of every page (loads the JS)
├── css/style.css        Our stylesheet
├── js/
│   ├── validation.js    Regex checks for every form with class="validate"
│   ├── events.js        Live search on the home page
│   ├── booking.js       Booking without reloading the page
│   └── bookings.js      Update / cancel without reloading the page
├── assets/media/welcome.wav   Audio for the home page
├── uploads/             Uploaded event images
└── sql/schema.sql       Database tables + sample data
```

## CRUD at a glance

| | Events (admin) | Bookings (user) |
|---|---|---|
| **Create** | `event_form.php` (INSERT) | `book.php` (INSERT) |
| **Read**   | `index.php`, `search_events.php`, `event.php`, `admin.php` (SELECT) | `my_bookings.php` (SELECT) |
| **Update** | `event_form.php?id=…` (UPDATE) | `update_booking.php` (UPDATE) |
| **Delete** | `delete_event.php` (DELETE) | `delete_booking.php` (DELETE) |

## Where each requirement is met

| Requirement | Where |
|---|---|
| Valid HTML5 | `includes/header.php` (doctype, `header`, `nav`, `main`, `footer`), plus `section`, `article` and `figure` |
| User-friendly forms | Sign up, log in, booking and event forms, with labels and error messages under each field |
| HTML5 multimedia | `<audio controls>` on the home page (`index.php`) |
| External CSS | `css/style.css` |
| Async JS + DOM | `js/events.js`, `js/booking.js` and `js/bookings.js` use `fetch()` and change the page without reloading |
| JS regex validation | `js/validation.js`: the `rules` object holds one regular expression per field type |
| PHP: database, uploads, validation | Uploads are in `event_form.php` (type, size, `getimagesize()`, random file name). Every form is checked again in PHP. |
| Full CRUD with PDO | See the table above |
| Prepared statements | Every query with user input uses `$pdo->prepare(...)` and `->execute([...])` |
| `htmlspecialchars()` | The `e()` function in `includes/functions.php` is used on everything printed. `search_events.php` escapes text before sending it to JavaScript. |
| Bonus: login system | `password_hash()` and `password_verify()`, a 15-minute timeout in `includes/auth.php`, and logout |

Users can only change their own bookings (every query also checks `user_id`), and admin pages check the role.

**About sanitizing:** input is checked when it arrives and saved as typed, then escaped with
`htmlspecialchars()` when it is printed. That way text like `Tom & Jerry` never turns into `Tom &amp;amp; Jerry`.
