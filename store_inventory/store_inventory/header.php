<?php
$current = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Store Inventory Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-sm navbar-dark app-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">Store Inventory Tracker</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current == 'index.php' ? 'active' : ''; ?>" href="index.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current == 'create.php' ? 'active' : ''; ?>" href="create.php">Add Product</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container py-4">
