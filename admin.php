<?php
require_once __DIR__ . '/config/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Amora Jewels</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="admin.php">✨ Amora Admin</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="text-light small me-2">Hello, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
            <a href="index.php" class="btn btn-outline-light btn-sm">View Site</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Inventory Management</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" onclick="resetForm()">+ Add Product</button>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="inventoryTable" class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>SKU</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Metal</th>
                            <th>Chain</th>
                            <th>Length</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['sku']) ?></strong></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['category']) ?></td>
                            <td><?= htmlspecialchars($p['metal_type']) ?></td>
                            <td><?= htmlspecialchars($p['chain_style']) ?></td>
                            <td><?= htmlspecialchars($p['length_inches']) ?>"</td>
                            <td>$<?= number_format($p['price'], 2) ?></td>
                            <td><?= (int)$p['stock_qty'] ?></td>
                            <td>
                                <?php
                                    $badge = match($p['status']) {
                                        'Active' => 'bg-success',
                                        'Low Stock' => 'bg-warning text-dark',
                                        default => 'bg-secondary'
                                    };
                                ?>
                                <span class="badge <?= $badge ?>"><?= htmlspecialchars($p['status']) ?></span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary"
                                    onclick='editProduct(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                                <a href="actions.php?action=delete&id=<?= (int)$p['id'] ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete this product?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="actions.php" method="POST" class="modal-content">
            <input type="hidden" name="action" id="formAction" value="create">
            <input type="hidden" name="id" id="productId" value="">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitle">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" id="sku" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" id="category" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Metal Type</label>
                        <input type="text" name="metal_type" id="metal_type" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Chain Style</label>
                        <input type="text" name="chain_style" id="chain_style" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Length (inches)</label>
                        <input type="number" step="0.01" name="length_inches" id="length_inches" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" id="price" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Stock Qty</label>
                        <input type="number" name="stock_qty" id="stock_qty" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Low Stock">Low Stock</option>
                            <option value="Discontinued">Discontinued</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Supplier</label>
                        <input type="text" name="supplier" id="supplier" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/dataTables.min.js"></script>
<script src="assets/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#inventoryTable').DataTable();
});

function resetForm() {
    $('#modalTitle').text('Add Product');
    $('#formAction').val('create');
    $('#productId').val('');
    $('form')[0].reset();
}

function editProduct(p) {
    $('#modalTitle').text('Edit Product');
    $('#formAction').val('update');
    $('#productId').val(p.id);
    $('#sku').val(p.sku);
    $('#name').val(p.name);
    $('#category').val(p.category);
    $('#metal_type').val(p.metal_type);
    $('#chain_style').val(p.chain_style);
    $('#length_inches').val(p.length_inches);
    $('#price').val(p.price);
    $('#stock_qty').val(p.stock_qty);
    $('#supplier').val(p.supplier);
    $('#status').val(p.status);
    new bootstrap.Modal(document.getElementById('productModal')).show();
}
</script>
</body>
</html>