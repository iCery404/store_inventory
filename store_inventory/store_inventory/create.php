<?php
require "db.php";

$categories = ["Canned Goods", "Noodles", "Beverages", "Snacks", "Condiments", "Toiletries", "Household", "Others"];

$errors = [];
$product_name = "";
$category = "";
$unit_price = "";
$stock_quantity = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = trim($_POST["product_name"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $unit_price = trim($_POST["unit_price"] ?? "");
    $stock_quantity = trim($_POST["stock_quantity"] ?? "");

    if ($product_name == "") {
        $errors[] = "Product name is required.";
    } elseif (strlen($product_name) < 2 || strlen($product_name) > 100) {
        $errors[] = "Product name must be between 2 and 100 characters.";
    }

    if ($category == "") {
        $errors[] = "Category is required.";
    } elseif (!in_array($category, $categories)) {
        $errors[] = "Please choose a valid category.";
    }

    if ($unit_price == "") {
        $errors[] = "Unit price is required.";
    } elseif (!is_numeric($unit_price)) {
        $errors[] = "Unit price must be a number.";
    } elseif ($unit_price <= 0 || $unit_price > 999999.99) {
        $errors[] = "Unit price must be greater than 0 and not more than 999,999.99.";
    }

    if ($stock_quantity == "") {
        $errors[] = "Stock quantity is required.";
    } elseif (!ctype_digit($stock_quantity)) {
        $errors[] = "Stock quantity must be a whole number (0 or higher).";
    } elseif ($stock_quantity > 100000) {
        $errors[] = "Stock quantity must not be more than 100,000.";
    }

    if (count($errors) == 0) {
        try {
            $sql = "INSERT INTO products (product_name, category, unit_price, stock_quantity) VALUES (:product_name, :category, :unit_price, :stock_quantity)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":product_name" => $product_name,
                ":category" => $category,
                ":unit_price" => $unit_price,
                ":stock_quantity" => $stock_quantity
            ]);
            header("Location: index.php?added=1");
            exit;
        } catch (PDOException $e) {
            $errors[] = "The product could not be saved. Please try again.";
        }
    }
}

$pageTitle = "Add Product";
include "header.php";
?>

<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
        <div class="card shadow-sm">
            <div class="card-header app-card-header">
                <h1 class="h5 mb-0">Add New Product</h1>
            </div>
            <div class="card-body">

                <?php if (count($errors) > 0) { ?>
                    <div class="alert alert-danger">
                        <strong>Please fix the following:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error) { ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <form method="POST" action="create.php" novalidate>
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="product_name" name="product_name" maxlength="100" placeholder="Example: Lucky Me Pancit Canton" value="<?php echo htmlspecialchars($product_name); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Select a category</option>
                            <?php foreach ($categories as $cat) { ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category == $cat ? "selected" : ""; ?>><?php echo htmlspecialchars($cat); ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="unit_price" class="form-label">Unit Price (₱) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control" id="unit_price" name="unit_price" placeholder="0.00" value="<?php echo htmlspecialchars($unit_price); ?>">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="stock_quantity" class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" step="1" min="0" class="form-control" id="stock_quantity" name="stock_quantity" placeholder="0" value="<?php echo htmlspecialchars($stock_quantity); ?>">
                        </div>
                    </div>

                    <p class="text-muted small">Fields marked with <span class="text-danger">*</span> are required.</p>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save Product</button>
                        <a href="index.php" class="btn btn-outline-secondary">View Products</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
