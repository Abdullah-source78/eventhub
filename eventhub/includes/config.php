<?php
// Application settings.
// Database defaults match a standard XAMPP install (user "root", empty password).
// Environment variables override them (used by the Docker test setup).

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'eventhub');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

// Log the user out after this many seconds without activity (15 minutes).
define('SESSION_TIMEOUT', (int) (getenv('SESSION_TIMEOUT') ?: 900));

// Image uploads for events.
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024); // 2 MB
