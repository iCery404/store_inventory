<?php
$current = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Store Inventory Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-sm navbar-light app-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <span class="brand-text">
                <span class="brand-title">Store Inventory</span>
                <span class="brand-sub">Tracker</span>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto gap-sm-1 pt-2 pt-sm-0">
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
