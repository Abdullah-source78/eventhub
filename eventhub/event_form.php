<?php
// CREATE and UPDATE events (admin only). One form does both:
//   event_form.php       -> add a new event
//   event_form.php?id=3  -> edit event 3
require_once 'includes/auth.php';
require_admin();

$categories = ['Workshop', 'Talk', 'Music', 'Sports', 'Business', 'Other'];
$errors = [];
$id = (int) ($_GET['id'] ?? 0);

// Empty event for the "new" form.
$event = [
    'title' => '', 'description' => '', 'category' => 'Workshop', 'venue' => '',
    'event_date' => '', 'capacity' => 50, 'price' => 0, 'image' => '',
];

// Editing: load the event from the database.
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM events WHERE id = ?');
    $stmt->execute([$id]);
    $event = $stmt->fetch();
    if (!$event) {
        set_message('Event not found.', 'error');
        go_to('admin.php');
    }
}

// The form was submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event['title'] = trim($_POST['title'] ?? '');
    $event['description'] = trim($_POST['description'] ?? '');
    $event['category'] = $_POST['category'] ?? '';
    $event['venue'] = trim($_POST['venue'] ?? '');
    $event['event_date'] = $_POST['event_date'] ?? '';   // looks like "2027-02-14T09:00"
    $event['capacity'] = $_POST['capacity'] ?? '';
    $event['price'] = $_POST['price'] ?? '';

    // Check the input on the server.
    if (strlen($event['title']) < 3 || strlen($event['title']) > 150) {
        $errors[] = 'Title must be 3-150 characters.';
    }
    if (strlen($event['description']) < 10) {
        $errors[] = 'Description must be at least 10 characters.';
    }
    if (!in_array($event['category'], $categories)) {
        $errors[] = 'Please pick a category.';
    }
    if (strlen($event['venue']) < 3 || strlen($event['venue']) > 150) {
        $errors[] = 'Venue must be 3-150 characters.';
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $event['event_date'])) {
        $errors[] = 'Please enter a valid date and time.';
    }
    if (!preg_match('/^[1-9]\d{0,4}$/', $event['capacity'])) {
        $errors[] = 'Capacity must be a whole number from 1 to 99999.';
    }
    if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $event['price'])) {
        $errors[] = 'Price must be a number like 0 or 15.50.';
    }

    // When editing, capacity cannot be less than the seats people already booked.
    if ($id > 0) {
        $stmt = $pdo->prepare('SELECT SUM(seats) FROM bookings WHERE event_id = ?');
        $stmt->execute([$id]);
        $booked = (int) $stmt->fetchColumn();
        if ((int) $event['capacity'] < $booked) {
            $errors[] = "Capacity cannot be less than the $booked seats already booked.";
        }
    }

    // ----- Image upload (optional) -----
    $newImage = '';
    $file = $_FILES['image'] ?? null;

    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed. Please try again.';
        } elseif (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $errors[] = 'Only JPG, PNG, GIF or WEBP images are allowed.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image must be 2 MB or smaller.';
        } elseif (getimagesize($file['tmp_name']) === false) {
            // getimagesize() reads the file itself, so a fake "image" is caught here.
            $errors[] = 'That file is not a real image.';
        } elseif (count($errors) === 0) {
            // Save it with a random name so no one can pick names like "hack.php".
            $newImage = uniqid('event_') . '.' . $extension;
            move_uploaded_file($file['tmp_name'], 'uploads/' . $newImage);
        }
    }

    // ----- Save to the database -----
    if (count($errors) === 0) {
        $date = str_replace('T', ' ', $event['event_date']); // MySQL wants "2027-02-14 09:00"

        if ($id > 0) {
            // UPDATE: keep the old image unless a new one was uploaded.
            $image = $newImage ?: $event['image'];
            $stmt = $pdo->prepare(
                'UPDATE events SET title = ?, description = ?, category = ?, venue = ?,
                 event_date = ?, capacity = ?, price = ?, image = ? WHERE id = ?'
            );
            $stmt->execute([$event['title'], $event['description'], $event['category'], $event['venue'],
                            $date, $event['capacity'], $event['price'], $image, $id]);

            // Delete the old picture file if it was replaced.
            if ($newImage && $event['image'] && file_exists('uploads/' . $event['image'])) {
                unlink('uploads/' . $event['image']);
            }
            set_message('Event updated.');
        } else {
            // CREATE
            $stmt = $pdo->prepare(
                'INSERT INTO events (title, description, category, venue, event_date, capacity, price, image)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$event['title'], $event['description'], $event['category'], $event['venue'],
                            $date, $event['capacity'], $event['price'], $newImage]);
            set_message('Event created.');
        }
        go_to('admin.php');
    }
}

// <input type="datetime-local"> needs "2027-02-14T09:00".
$dateValue = str_replace(' ', 'T', substr($event['event_date'], 0, 16));

$pageTitle = $id > 0 ? 'Edit Event' : 'New Event';
require 'includes/header.php';
?>
<section class="form-card form-card-wide">
    <h1><?= e($pageTitle) ?></h1>
    <?php foreach ($errors as $error): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <!-- enctype="multipart/form-data" is needed to upload files -->
    <form class="form validate" method="post" enctype="multipart/form-data" novalidate>
        <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= e($event['title']) ?>" data-rule="text">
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
                    <?php foreach ($categories as $category): ?>
                        <option <?= $category === $event['category'] ? 'selected' : '' ?>><?= e($category) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="venue">Venue</label>
                <input type="text" id="venue" name="venue" value="<?= e($event['venue']) ?>" data-rule="text">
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
                <input type="number" id="capacity" name="capacity" min="1" value="<?= e($event['capacity']) ?>" data-rule="capacity">
                <small class="error-msg"></small>
            </div>
            <div class="field">
                <label for="price">Price (Rs.)</label>
                <input type="text" id="price" name="price" value="<?= e($event['price']) ?>" data-rule="price">
                <small class="error-msg"></small>
            </div>
        </div>
        <div class="field">
            <label for="image">Image (JPG, PNG, GIF or WEBP, max 2 MB)</label>
            <?php if ($event['image']): ?>
                <img class="thumb thumb-large" src="uploads/<?= e($event['image']) ?>" alt="Current image">
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Save event</button>
            <a class="btn btn-ghost" href="admin.php">Cancel</a>
        </div>
    </form>
</section>
<?php require 'includes/footer.php'; ?>
