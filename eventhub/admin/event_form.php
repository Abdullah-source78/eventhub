<?php
// CREATE and UPDATE (events): one form for both.
//   event_form.php        -> new event
//   event_form.php?id=5   -> edit event 5
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$categories = ['Workshop', 'Talk', 'Music', 'Sports', 'Business', 'Other'];

// Load the event when editing.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = [
    'title' => '', 'description' => '', 'category' => 'Workshop', 'venue' => '',
    'event_date' => '', 'capacity' => '50', 'price' => '0', 'image' => null,
];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM events WHERE id = ?');
    $stmt->execute([$id]);
    $event = $stmt->fetch();
    if (!$event) {
        flash('Event not found.', 'error');
        redirect('index.php');
    }
}

// Checks an uploaded image and saves it. Returns [newFileName, error].
function save_uploaded_image($file)
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null]; // no image chosen: that's fine
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Image upload failed (error code ' . (int) $file['error'] . ').'];
    }
    if ($file['size'] > MAX_UPLOAD_BYTES) {
        return [null, 'Image must be 2 MB or smaller.'];
    }

    // Check the real file type from its contents, not the name the browser sent.
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        return [null, 'Only JPG, PNG, GIF or WEBP images are allowed.'];
    }

    // Our own random file name, so users cannot choose names like "shell.php".
    $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
        return [null, 'Could not save the image on the server.'];
    }
    return [$name, null];
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read the submitted values.
    $event['title']       = trim($_POST['title'] ?? '');
    $event['description'] = trim($_POST['description'] ?? '');
    $event['category']    = $_POST['category'] ?? '';
    $event['venue']       = trim($_POST['venue'] ?? '');
    $event['event_date']  = $_POST['event_date'] ?? '';
    $event['capacity']    = $_POST['capacity'] ?? '';
    $event['price']       = $_POST['price'] ?? '';

    // Server-side validation.
    if (!csrf_valid()) {
        $errors[] = 'Invalid form token. Please try again.';
    }
    if (strlen($event['title']) < 3 || strlen($event['title']) > 150) {
        $errors[] = 'Title must be 3-150 characters.';
    }
    if (strlen($event['description']) < 10) {
        $errors[] = 'Description must be at least 10 characters.';
    }
    if (!in_array($event['category'], $categories, true)) {
        $errors[] = 'Please pick a category.';
    }
    if (strlen($event['venue']) < 3 || strlen($event['venue']) > 150) {
        $errors[] = 'Venue must be 3-150 characters.';
    }
    $date = DateTime::createFromFormat('Y-m-d\TH:i', $event['event_date']);
    if (!$date) {
        $errors[] = 'Please enter a valid date and time.';
    }
    if (!preg_match('/^\d{1,5}$/', $event['capacity']) || (int) $event['capacity'] < 1) {
        $errors[] = 'Capacity must be a whole number from 1 to 99999.';
    }
    if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $event['price'])) {
        $errors[] = 'Price must be a number like 0 or 15.50.';
    }

    // When editing, capacity cannot go below the seats already booked.
    if ($id && !$errors) {
        $stmt = db()->prepare('SELECT COALESCE(SUM(seats), 0) FROM bookings WHERE event_id = ?');
        $stmt->execute([$id]);
        $booked = (int) $stmt->fetchColumn();
        if ((int) $event['capacity'] < $booked) {
            $errors[] = "Capacity cannot be lower than the $booked seats already booked.";
        }
    }

    // Upload the image only if everything else is valid.
    $newImage = null;
    if (!$errors) {
        [$newImage, $uploadError] = save_uploaded_image($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
        if ($uploadError) {
            $errors[] = $uploadError;
        }
    }

    if (!$errors) {
        $params = [
            $event['title'], $event['description'], $event['category'], $event['venue'],
            $date->format('Y-m-d H:i:00'), (int) $event['capacity'], $event['price'],
        ];

        if ($id) {
            // UPDATE
            $image = $newImage ?? $event['image'];
            $stmt = db()->prepare(
                'UPDATE events SET title = ?, description = ?, category = ?, venue = ?,
                        event_date = ?, capacity = ?, price = ?, image = ?
                 WHERE id = ?'
            );
            $stmt->execute(array_merge($params, [$image, $id]));

            // Remove the old picture if it was replaced.
            if ($newImage && $event['image'] && is_file(UPLOAD_DIR . $event['image'])) {
                unlink(UPLOAD_DIR . $event['image']);
            }
            flash('Event updated.');
        } else {
            // CREATE
            $stmt = db()->prepare(
                'INSERT INTO events (title, description, category, venue, event_date, capacity, price, image)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute(array_merge($params, [$newImage]));
            flash('Event created.');
        }
        redirect('index.php');
    }
}

// Value for <input type="datetime-local"> is "2027-02-14T09:00".
$dateValue = $event['event_date'] ? str_replace(' ', 'T', substr($event['event_date'], 0, 16)) : '';

$pageTitle = $id ? 'Edit event' : 'New event';
require __DIR__ . '/../includes/header.php';
?>
<section class="form-card form-card-wide">
    <h1><?= $id ? 'Edit event' : 'New event' ?></h1>
    <?php foreach ($errors as $err): ?>
        <p class="alert alert-error"><?= e($err) ?></p>
    <?php endforeach; ?>

    <form class="form" method="post" enctype="multipart/form-data" novalidate data-validate
          action="event_form.php<?= $id ? '?id=' . (int) $id : '' ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= e($event['title']) ?>" data-rule="title">
            <small class="error-msg"></small>
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" data-rule="description"><?= e($event['description']) ?></textarea>
            <small class="error-msg"></small>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $cat === $event['category'] ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="venue">Venue</label>
                <input type="text" id="venue" name="venue" value="<?= e($event['venue']) ?>" data-rule="title">
                <small class="error-msg"></small>
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="event_date">Date and time</label>
                <input type="datetime-local" id="event_date" name="event_date" value="<?= e($dateValue) ?>" data-rule="datetime">
                <small class="error-msg"></small>
            </div>
            <div class="field">
                <label for="capacity">Capacity</label>
                <input type="number" id="capacity" name="capacity" min="1" value="<?= e($event['capacity']) ?>" data-rule="integer">
                <small class="error-msg"></small>
            </div>
            <div class="field">
                <label for="price">Price (Rs.)</label>
                <input type="text" id="price" name="price" value="<?= e($event['price']) ?>" data-rule="price" inputmode="decimal">
                <small class="error-msg"></small>
            </div>
        </div>
        <div class="field">
            <label for="image">Image (JPG, PNG, GIF or WEBP, max 2 MB)</label>
            <?php if (!empty($event['image'])): ?>
                <img class="thumb thumb-large" src="../uploads/<?= e($event['image']) ?>" alt="Current image">
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" data-rule="image">
            <small class="error-msg"></small>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn"><?= $id ? 'Save changes' : 'Create event' ?></button>
            <a class="btn btn-ghost" href="index.php">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
