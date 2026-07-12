<?php
require_once __DIR__ . '/config.php';

include 'auth.php';

// Check if the logged-in user is an admin
if ($_SESSION['role'] != 'admin') {
    header('Location: ' . BASE_URL . '/index.php');
    exit();
}

?>
