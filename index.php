<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="hero-wrap">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Luxury Shipping Container Homes</h1>
            <p class="hero-subtitle">
                Modern, elegant, and built for comfortable living. Discover premium container homes designed by Bullex Homes.
            </p>
            <a href="<?= BASE_URL ?>/buyer/products.php" class="btn btn-gold btn-lg mt-3 px-4 py-2">
                Explore Collection
            </a>
        </div>
    </div>
</div>

<div class="container">
    <div class="py-5">
        <h2 class="section-title text-center mb-4">Featured Homes</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card home-card">
                    <img src="<?= BASE_URL ?>/images/products/home1.png" class="card-img-top" alt="Home 1">
                    <div class="card-body">
                        <h5 class="card-title">Modern One-Bedroom</h5>
                        <p class="card-text">Perfect for personal living or vacation use.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card home-card">
                    <img src="<?= BASE_URL ?>/images/products/home2.png" class="card-img-top" alt="Home 2">
                    <div class="card-body">
                        <h5 class="card-title">Luxury Family Home</h5>
                        <p class="card-text">Spacious design made for family comfort.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card home-card">
                    <img src="<?= BASE_URL ?>/images/products/home3.png" class="card-img-top" alt="Home 3">
                    <div class="card-body">
                        <h5 class="card-title">Compact Office Unit</h5>
                        <p class="card-text">A stylish container solution for business use.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
