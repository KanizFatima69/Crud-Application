<?php
require_once __DIR__ . '/config/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO products (sku, name, category, metal_type, chain_style, length_inches, price, stock_qty, supplier, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        trim($_POST['sku']),
        trim($_POST['name']),
        trim($_POST['category']),
        trim($_POST['metal_type']),
        trim($_POST['chain_style']),
        (float)$_POST['length_inches'],
        (float)$_POST['price'],
        (int)$_POST['stock_qty'],
        trim($_POST['supplier']),
        $_POST['status']
    ]);
    header('Location: admin.php?msg=Product+added+successfully');
    exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE products SET sku=?, name=?, category=?, metal_type=?, chain_style=?, length_inches=?, price=?, stock_qty=?, supplier=?, status=? WHERE id=?");
    $stmt->execute([
        trim($_POST['sku']),
        trim($_POST['name']),
        trim($_POST['category']),
        trim($_POST['metal_type']),
        trim($_POST['chain_style']),
        (float)$_POST['length_inches'],
        (float)$_POST['price'],
        (int)$_POST['stock_qty'],
        trim($_POST['supplier']),
        $_POST['status'],
        (int)$_POST['id']
    ]);
    header('Location: admin.php?msg=Product+updated+successfully');
    exit;
}

if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    header('Location: admin.php?msg=Product+deleted+successfully');
    exit;
}

header('Location: admin.php');
exit;
?>