<?php
require "db.php";

$products = [];
$loadError = "";
$inStock = 0;
$lowStock = 0;
$outStock = 0;

try {
    $stmt = $pdo->query("SELECT id, product_name, category, unit_price, stock_quantity, created_at FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();
    foreach ($products as $item) {
        if ($item["stock_quantity"] == 0) {
            $outStock++;
        } elseif ($item["stock_quantity"] <= 10) {
            $lowStock++;
        } else {
            $inStock++;
        }
    }
} catch (PDOException $e) {
    $loadError = "The products could not be loaded. Please make sure the database was imported correctly.";
}

$pageTitle = "Products";
include "header.php";
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h4 mb-0">Product Inventory</h1>
        <small class="text-muted">All saved products in the store</small>
    </div>
    <a href="create.php" class="btn btn-primary">+ Add Product</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="tile tile-total">
            <div class="tile-label">Total Products</div>
            <div class="tile-value"><?php echo count($products); ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="tile tile-in">
            <div class="tile-label">In Stock</div>
            <div class="tile-value"><?php echo $inStock; ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="tile tile-low">
            <div class="tile-label">Low Stock</div>
            <div class="tile-value"><?php echo $lowStock; ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="tile tile-out">
            <div class="tile-label">Out of Stock</div>
            <div class="tile-value"><?php echo $outStock; ?></div>
        </div>
    </div>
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
    <div class="card">
        <div class="card-body empty-box">
            <p class="mb-3">No records found.</p>
            <a href="create.php" class="btn btn-outline-primary">Add your first product</a>
        </div>
    </div>
<?php } else { ?>
    <div class="card">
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
                                    <span class="badge badge-out">Out of Stock</span>
                                <?php } elseif ($row["stock_quantity"] <= 10) { ?>
                                    <span class="badge badge-low">Low Stock</span>
                                <?php } else { ?>
                                    <span class="badge badge-in">In Stock</span>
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
