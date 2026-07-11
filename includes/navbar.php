<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/BullexHomes/index.php">
            BULLEX HOMES
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <?php

                // GUEST
                if(!isset($_SESSION['user_id'])){

                ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/buyer/products.php">Homes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/buyer/about.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/buyer/contact.php">Contact</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-2"
                           href="/BullexHomes/login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-gold ms-2"
                           href="/BullexHomes/register.php">
                            Register
                        </a>
                    </li>

                <?php

                }

                // BUYER
                elseif($_SESSION['role']=="buyer"){

                ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/buyer/products.php">Homes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/buyer/cart.php">Cart</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/buyer/orders.php">Orders</a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-danger ms-2"
                           href="/BullexHomes/logout.php">
                            Logout
                        </a>
                    </li>

                <?php

                }

                // ADMIN
                else{

                ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/admin/dashboard.php">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/admin/products.php">Products</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/admin/users.php">Users</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/admin/inventory.php">Inventory</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/BullexHomes/admin/audit.php">Audit Logs</a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            Admin: <?= htmlspecialchars($_SESSION['fullname']) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-danger ms-2"
                           href="/BullexHomes/logout.php">
                            Logout
                        </a>
                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>
</nav>