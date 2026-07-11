<?php

include 'auth.php';

// Check if the logged-in user is an admin
if ($_SESSION['role'] != 'admin') {
    header("Location: /BullexHomes/index.php");
    exit();
}

?>