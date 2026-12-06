<?php
require "db.php";

$products = [];
$loadError = "";

try {
    $stmt = $pdo->query("SELECT id, product_name, category, unit_price, stock_quantity, created_at FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $loadError = "The products could not be loaded. Please make sure the database was imported correctly.";
}

$pageTitle = "Products";
include "header.php";
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h4 mb-0">Product Inventory</h1>
        <small class="text-muted">Total products: <?php echo count($products); ?></small>
    </div>
    <a href="create.php" class="btn btn-primary">+ Add Product</a>
</div>

<?php if (isset($_GET["added"])) { ?>
    <div class="alert alert-success alert-dismissible fade show">
        Product was added successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php } ?>

<?php if ($loadError != "") { ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($loadError); ?></div>
<?php } elseif (count($products) == 0) { ?>
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <p class="mb-3">No records found.</p>
            <a href="create.php" class="btn btn-outline-primary">Add your first product</a>
        </div>
    </div>
<?php } else { ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="app-thead">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-center">Stock</th>
                        <th>Status</th>
                        <th>Date Added</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $row) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["id"]); ?></td>
                            <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["category"]); ?></td>
                            <td class="text-end">₱<?php echo number_format($row["unit_price"], 2); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($row["stock_quantity"]); ?></td>
                            <td>
                                <?php if ($row["stock_quantity"] == 0) { ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php } elseif ($row["stock_quantity"] <= 10) { ?>
                                    <span class="badge bg-warning text-dark">Low Stock</span>
                                <?php } else { ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php } ?>
                            </td>
                            <td><?php echo htmlspecialchars(date("M d, Y h:i A", strtotime($row["created_at"]))); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php } ?>

<?php include "footer.php"; ?>
