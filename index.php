<?php
require_once __DIR__ . '/config/db.php';

$stmt = $pdo->query("SELECT * FROM products WHERE status != 'Discontinued' ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amora Jewels | Permanent Jewellery</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">✨ Amora Jewels</a>
        <div class="ms-auto">
            <?php if (!empty($_SESSION['admin_id'])): ?>
                <a href="admin.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light btn-sm">Admin Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<header class="bg-white py-5 border-bottom">
    <div class="container text-center">
        <h1 class="display-5 fw-bold text-dark">Permanent Jewellery Collection</h1>
        <p class="lead text-muted">Handcrafted 14k Gold Filled, Solid Gold &amp; Sterling Silver pieces welded to last.</p>
    </div>
</header>

<main class="container my-5">
    <div class="row g-4">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No products available right now.</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-secondary"><?= htmlspecialchars($item['category']) ?></span>
                                <?php if ($item['status'] === 'Low Stock'): ?>
                                    <span class="badge bg-warning text-dark">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php endif; ?>
                            </div>
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($item['name']) ?></h5>
                            <p class="card-text text-muted small mb-2">
                                <strong>SKU:</strong> <?= htmlspecialchars($item['sku']) ?><br>
                                <strong>Metal:</strong> <?= htmlspecialchars($item['metal_type']) ?><br>
                                <strong>Chain:</strong> <?= htmlspecialchars($item['chain_style']) ?> (<?= htmlspecialchars($item['length_inches']) ?>")
                            </p>
                            <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="fs-5 fw-bold text-dark">$<?= number_format($item['price'], 2) ?></span>
                                <span class="small text-muted">Qty: <?= (int)$item['stock_qty'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>&copy; <?= date('Y') ?> Amora Jewels. All rights reserved.</small>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>