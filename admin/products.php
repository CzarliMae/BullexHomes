<?php

include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

$result = mysqli_query($conn,"
SELECT products.*, categories.category_name
FROM products
LEFT JOIN categories
ON products.category_id = categories.category_id
ORDER BY product_id DESC
");

?>

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Manage Products</h2>

        <a href="add-product.php"
           class="btn btn-gold">

            + Add Product

        </a>

    </div>

    <table class="table table-hover align-middle">

        <thead>

            <tr>

                <th>Image</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th width="170">Action</th>

            </tr>

        </thead>

        <tbody>

        <?php while($row = mysqli_fetch_assoc($result)): ?>

            <tr>

                <td>

                    <img
                    src="../uploads/<?= $row['image']; ?>"
                    width="80">

                </td>

                <td><?= htmlspecialchars($row['product_name']); ?></td>

                <td><?= htmlspecialchars($row['category_name']); ?></td>

                <td>₱<?= number_format($row['price'],2); ?></td>

                <td><?= $row['stock']; ?></td>

                <td>

                    <a href="edit-product.php?id=<?= $row['product_id']; ?>"
                       class="btn btn-sm btn-primary">

                        Edit

                    </a>

                    <a href="delete-product.php?id=<?= $row['product_id']; ?>"
                       class="btn btn-sm btn-danger">

                        Delete

                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php include '../includes/footer.php'; ?>