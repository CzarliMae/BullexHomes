<?php
session_start();

include 'includes/db.php';

if(isset($_SESSION['user_id'])){

    mysqli_query($conn,"
    INSERT INTO audit_logs(user_id,activity)
    VALUES('{$_SESSION['user_id']}','Logged Out')
    ");

}

session_destroy();

header("Location: login.php");
exit();