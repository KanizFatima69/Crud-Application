<?php
require_once __DIR__ . '/config/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$products = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();
}

// Dashboard KPI Metrics
$totalItems = count($products);
$totalStock = 0;
$lowStockCount = 0;
$inventoryValue = 0;
foreach ($products as $p) {
    $totalStock += (int)$p['stock_qty'];
    $inventoryValue += ((float)$p['price'] * (int)$p['stock_qty']);
    if ($p['status'] === 'Low Stock') {
        $lowStockCount++;
    }
}

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vault Dashboard | Amora Jewels</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">
</head>
<body style="background-color: #FAF6F0; color: #241C15;">

<nav class="navbar navbar-expand-lg py-3" style="background-color: #1E1712; border-bottom: 2px solid #D4AF37;">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="admin.php" style="font-family: Georgia, 'Times New Roman', serif; color: #D4AF37; letter-spacing: 3px; font-size: 1.15rem;">
            AMORA <span style="font-size: 0.75rem; color: #C9B79C; letter-spacing: 2px;">ATELIER</span>
        </a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="small me-3 text-uppercase d-none d-md-inline" style="color: #C9B79C; letter-spacing: 1px; font-size: 0.7rem;">
                Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?>
            </span>
            <a href="index.php" class="btn btn-sm rounded-0 px-3" style="border: 1px solid #D4AF37; color: #D4AF37; font-size: 0.72rem; letter-spacing: 1px;">VIEW STORE</a>
            <a href="logout.php" class="btn btn-sm rounded-0 px-3" style="background-color: #8B2635; color: #FFF; font-size: 0.72rem; letter-spacing: 1px;">LOGOUT</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 my-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <p class="text-uppercase mb-0" style="color: #B8860B; letter-spacing: 3px; font-size: 0.68rem;">Inventory Control</p>
            <h2 class="mb-0" style="font-family: Georgia, 'Times New Roman', serif; color: #1E1712;">Vault Overview</h2>
        </div>
        <button class="btn rounded-0 px-4 py-2 fw-semibold text-uppercase" style="background: linear-gradient(135deg, #D4AF37, #B8860B); color: #1E1712; letter-spacing: 1.5px; font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#productModal" onclick="resetForm()">
            + Add New Piece
        </button>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-0 border-0 shadow-sm h-100" style="background-color: #FFFFFF; border-left: 4px solid #D4AF37 !important;">
                <div class="card-body py-3">
                    <small class="text-uppercase d-block mb-1" style="color: #8C7355; letter-spacing: 1.5px; font-size: 0.68rem;">Total Designs</small>
                    <h3 class="mb-0" style="font-family: Georgia, 'Times New Roman', serif; color: #1E1712;"><?= $totalItems ?></h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-0 border-0 shadow-sm h-100" style="background-color: #FFFFFF; border-left: 4px solid #1E1712 !important;">
                <div class="card-body py-3">
                    <small class="text-uppercase d-block mb-1" style="color: #8C7355; letter-spacing: 1.5px; font-size: 0.68rem;">Units In Vault</small>
                    <h3 class="mb-0" style="font-family: Georgia, 'Times New Roman', serif; color: #1E1712;"><?= $totalStock ?></h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-0 border-0 shadow-sm h-100" style="background-color: #FFFFFF; border-left: 4px solid #B8860B !important;">
                <div class="card-body py-3">
                    <small class="text-uppercase d-block mb-1" style="color: #8C7355; letter-spacing: 1.5px; font-size: 0.68rem;">Total Vault Value</small>
                    <h3 class="mb-0" style="font-family: Georgia, 'Times New Roman', serif; color: #B8860B;">$<?= number_format($inventoryValue, 2) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-0 border-0 shadow-sm h-100" style="background-color: #FFFFFF; border-left: 4px solid #9C6B16 !important;">
                <div class="card-body py-3">
                    <small class="text-uppercase d-block mb-1" style="color: #8C7355; letter-spacing: 1.5px; font-size: 0.68rem;">Low Stock Alerts</small>
                    <h3 class="mb-0" style="font-family: Georgia, 'Times New Roman', serif; color: #9C6B16;"><?= $lowStockCount ?></h3>
                </div>
            </div>
        </div>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-success rounded-0 alert-dismissible fade show">
            <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- DataTable Card -->
    <div class="card rounded-0 border-0 shadow-sm" style="background-color: #FFFFFF; border-top: 3px solid #D4AF37 !important;">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="inventoryTable" class="table table-hover align-middle">
                    <thead style="background-color: #1E1712; color: #D4AF37; font-size: 0.78rem; letter-spacing: 1px;" class="text-uppercase">
                        <tr>
                            <th>SKU</th>
                            <th>Piece Name</th>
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
                    <tbody class="small">
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <td><strong style="color: #1E1712;"><?= htmlspecialchars($p['sku']) ?></strong></td>
                            <td class="fw-medium"><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['category']) ?></td>
                            <td><?= htmlspecialchars($p['metal_type']) ?></td>
                            <td><?= htmlspecialchars($p['chain_style']) ?></td>
                            <td><?= htmlspecialchars($p['length_inches']) ?>"</td>
                            <td class="fw-semibold" style="color: #B8860B;">$<?= number_format($p['price'], 2) ?></td>
                            <td><?= (int)$p['stock_qty'] ?></td>
                            <td>
                                <?php if ($p['status'] === 'Active'): ?>
                                    <span class="badge rounded-0" style="background-color: #EAF3EC; color: #2D5A36; border: 1px solid #B7D7BD;">Active</span>
                                <?php elseif ($p['status'] === 'Low Stock'): ?>
                                    <span class="badge rounded-0" style="background-color: #FBF0D9; color: #9C6B16; border: 1px solid #E5C989;">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge rounded-0 bg-secondary">Discontinued</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm rounded-0 px-2" style="border: 1px solid #B8860B; color: #B8860B; font-size: 0.72rem;"
                                    onclick='editProduct(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                                <a href="actions.php?action=delete&id=<?= (int)$p['id'] ?>"
                                    class="btn btn-sm rounded-0 px-2" style="border: 1px solid #8B2635; color: #8B2635; font-size: 0.72rem;"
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
        <form action="actions.php" method="POST" class="modal-content rounded-0 border-0" style="background-color: #FAF6F0;">
            <input type="hidden" name="action" id="formAction" value="create">
            <input type="hidden" name="id" id="productId" value="">
            <div class="modal-header rounded-0" style="background-color: #1E1712; color: #D4AF37; border-bottom: 2px solid #D4AF37;">
                <h5 class="modal-title" style="font-family: Georgia, 'Times New Roman', serif; letter-spacing: 1px;" id="modalTitle">Add New Piece</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">SKU</label>
                        <input type="text" name="sku" id="sku" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Product Name</label>
                        <input type="text" name="name" id="name" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Category</label>
                        <input type="text" name="category" id="category" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Metal Type</label>
                        <input type="text" name="metal_type" id="metal_type" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Chain Style</label>
                        <input type="text" name="chain_style" id="chain_style" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Length (in)</label>
                        <input type="number" step="0.01" name="length_inches" id="length_inches" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Price ($)</label>
                        <input type="number" step="0.01" name="price" id="price" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Stock Qty</label>
                        <input type="number" name="stock_qty" id="stock_qty" class="form-control rounded-0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Status</label>
                        <select name="status" id="status" class="form-select rounded-0">
                            <option value="Active">Active</option>
                            <option value="Low Stock">Low Stock</option>
                            <option value="Discontinued">Discontinued</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-uppercase small" style="color: #5C4B38; font-size: 0.7rem; letter-spacing: 1px;">Supplier</label>
                        <input type="text" name="supplier" id="supplier" class="form-control rounded-0" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #E2D2BA;">
                <button type="button" class="btn btn-outline-secondary rounded-0 px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn rounded-0 px-4 fw-semibold" style="background: linear-gradient(135deg, #D4AF37, #B8860B); color: #1E1712;">Save Piece</button>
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
    $('#modalTitle').text('Add New Piece');
    $('#formAction').val('create');
    $('#productId').val('');
    $('form')[0].reset();
}

function editProduct(p) {
    $('#modalTitle').text('Edit Piece');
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