<?php
include '../includes/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

$selectedCategoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);

$categoriesResult = mysqli_query($conn, "
    SELECT categories.category_id, categories.category_name,
           MIN(products.image) AS category_image,
           COUNT(products.product_id) AS product_count
    FROM categories
    LEFT JOIN products ON products.category_id = categories.category_id
    GROUP BY categories.category_id, categories.category_name
    ORDER BY categories.category_name
");

$categories = [];
while ($category = mysqli_fetch_assoc($categoriesResult)) {
    $categories[] = $category;
}

$selectedCategory = null;
foreach ($categories as $category) {
    if ((int) $category['category_id'] === $selectedCategoryId) {
        $selectedCategory = $category;
        break;
    }
}

$products = [];
if ($selectedCategory) {
    $statement = mysqli_prepare($conn, "
        SELECT product_id, product_name, description, price, stock, image
        FROM products
        WHERE category_id = ?
        ORDER BY product_name
    ");
    mysqli_stmt_bind_param($statement, 'i', $selectedCategoryId);
    mysqli_stmt_execute($statement);
    $productsResult = mysqli_stmt_get_result($statement);

    while ($product = mysqli_fetch_assoc($productsResult)) {
        $products[] = $product;
    }
}
?>

<main class="products-page">
    <section class="container py-5" aria-labelledby="products-heading">
        <div class="products-heading text-center">
            <p class="text-gold fw-semibold mb-2">Find your ideal space</p>
            <h1 id="products-heading">Our Product Categories</h1>
            <p>Select a category to view its available designs.</p>
        </div>

        <div class="category-grid mt-5">
            <?php foreach ($categories as $category): ?>
                <?php $isSelected = (int) $category['category_id'] === $selectedCategoryId; ?>
                <a class="category-tile<?= $isSelected ? ' is-selected' : '' ?>"
                   href="?category=<?= (int) $category['category_id'] ?>#category-products"
                   <?= $isSelected ? 'aria-current="true"' : '' ?>>
                    <img src="<?= BASE_URL ?>/images/products/<?= rawurlencode($category['category_image'] ?: 'home1.png') ?>"
                         alt="<?= htmlspecialchars($category['category_name']) ?>"
                         loading="lazy">
                    <span class="category-overlay">
                        <strong><?= htmlspecialchars($category['category_name']) ?></strong>
                        <small><?= $isSelected ? 'Selected' : 'Choose design' ?></small>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (!$categories): ?>
            <p class="empty-products text-center mt-5">No product categories are available yet.</p>
        <?php endif; ?>
    </section>

    <?php if ($selectedCategory): ?>
        <section id="category-products" class="category-products">
            <div class="container py-5">
                <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
                    <div>
                        <p class="text-gold fw-semibold mb-2">Selected category</p>
                        <h2 class="mb-0"><?= htmlspecialchars($selectedCategory['category_name']) ?></h2>
                    </div>
                    <a class="btn btn-outline-dark" href="products.php">View all categories</a>
                </div>

                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <article class="product-card">
                            <img src="<?= BASE_URL ?>/images/products/<?= rawurlencode($product['image']) ?>"
                                 alt="<?= htmlspecialchars($product['product_name']) ?>"
                                 loading="lazy">
                            <div class="product-card-body">
                                <h3><?= htmlspecialchars($product['product_name']) ?></h3>
                                <p><?= htmlspecialchars($product['description']) ?></p>
                                <div class="product-meta">
                                    <strong>&#8369;<?= number_format($product['price'], 2) ?></strong>
                                    <span><?= (int) $product['stock'] ?> available</span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
