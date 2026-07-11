<?php

include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

// Dashboard Counts
$totalUsers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$totalProducts = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$totalOrders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$totalLogs = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM audit_logs"));

?>

<div class="container py-5">

    <h2 class="mb-4">
        Admin Dashboard
    </h2>

    <p class="text-muted">
        Welcome back,
        <strong><?= htmlspecialchars($_SESSION['fullname']); ?></strong>
    </p>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <h5>Total Users</h5>
                    <h1><?= $totalUsers ?></h1>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <h5>Total Homes</h5>
                    <h1><?= $totalProducts ?></h1>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <h5>Total Orders</h5>
                    <h1><?= $totalOrders ?></h1>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <h5>Audit Logs</h5>
                    <h1><?= $totalLogs ?></h1>
                </div>
            </div>
        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>