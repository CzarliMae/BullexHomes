<?php

include '../includes/admin_auth.php';
include '../includes/header.php';
include '../includes/navbar.php';

?>

<div class="container mt-5">

    <h1>Admin Dashboard</h1>

    <p>
        Welcome,
        <?= htmlspecialchars($_SESSION['fullname']); ?>
    </p>

</div>

<?php include '../includes/footer.php'; ?>