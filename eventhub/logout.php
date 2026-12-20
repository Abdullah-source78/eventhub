<?php
// Logout: forget the user and go back to the home page.
require_once 'includes/auth.php';

session_unset();
set_message('You have been logged out.');
go_to('index.php');
