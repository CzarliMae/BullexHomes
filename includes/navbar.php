<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- ==========================
        MAIN NAVBAR
========================== -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">

    <div class="container">

        <!-- Mobile Logo -->
        <a class="navbar-brand mobile-logo" href="<?= BASE_URL ?>/index.php">
            <img src="<?= BASE_URL ?>/images/logo/logosmall.png"
                 class="logo"
                 alt="Bullex Homes">
        </a>

        <!-- Toggle -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <!-- ======================
                 CENTER NAVIGATION
            ======================= -->

            <ul class="navbar-nav mx-auto">

                <?php if(!isset($_SESSION['user_id'])): ?>

                    <li class="nav-item">
                        <a class="nav-link active" href="<?= BASE_URL ?>/index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/buyer/products.php">Products</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/buyer/about.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/buyer/contact.php">Contact</a>
                    </li>

                <?php elseif($_SESSION['role']=="buyer"): ?>

                    <li class="nav-item">
                        <a class="nav-link active" href="<?= BASE_URL ?>/index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/buyer/products.php">Products</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/buyer/cart.php">
                            <i class="fa-solid fa-cart-shopping"></i> Cart
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/buyer/orders.php">Orders</a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link active" href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/admin/products.php">Products</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/admin/users.php">Users</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/admin/orders.php">Orders</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/admin/inventory.php">Inventory</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/admin/audit.php">Audit Logs</a>
                    </li>

                <?php endif; ?>

            </ul>

            <!-- ======================
                 RIGHT SIDE
            ======================= -->

            <div class="nav-actions d-flex align-items-center">

                <?php if(!isset($_SESSION['user_id'])): ?>

                    <a href="<?= BASE_URL ?>/login.php"
                       class="btn btn-login me-2">
                        Login
                    </a>

                    <a href="<?= BASE_URL ?>/register.php"
                       class="btn btn-gold">
                        Register
                    </a>

                <?php else: ?>

                    <span class="welcome-text me-3">
                        Hi, <?= htmlspecialchars($_SESSION['fullname']); ?>
                    </span>

                    <a href="<?= BASE_URL ?>/logout.php"
                       class="btn btn-danger">
                        Logout
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</nav>
