<?php
require_once __DIR__ . '/config/db.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Amora Jewels</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="d-flex align-items-center justify-content-center vh-100" style="background: linear-gradient(135deg, #1E1712 0%, #33271E 100%);">

<div class="card rounded-0 shadow-lg border-0" style="width: 100%; max-width: 420px; background-color: #FAF6F0; border-top: 4px solid #D4AF37 !important;">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <h3 class="mb-1" style="font-family: Georgia, 'Times New Roman', serif; color: #1E1712; letter-spacing: 3px;">AMORA</h3>
            <p class="text-uppercase mb-0" style="color: #B8860B; letter-spacing: 3px; font-size: 0.7rem;">Inventory Atelier</p>
            <div class="mx-auto mt-3" style="width: 40px; height: 1px; background-color: #D4AF37;"></div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger rounded-0 py-2 small"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label text-uppercase small" style="color: #5C4B38; letter-spacing: 1.5px; font-size: 0.72rem;">Username</label>
                <input type="text" name="username" class="form-control rounded-0 py-2" style="background-color: #FFFFFF; border-color: #D9C8AE;" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label text-uppercase small" style="color: #5C4B38; letter-spacing: 1.5px; font-size: 0.72rem;">Password</label>
                <input type="password" name="password" class="form-control rounded-0 py-2" style="background-color: #FFFFFF; border-color: #D9C8AE;" required>
            </div>
            <button type="submit" class="btn w-100 rounded-0 py-2 fw-semibold text-uppercase" style="background: linear-gradient(135deg, #D4AF37, #B8860B); color: #1E1712; letter-spacing: 2px; font-size: 0.78rem;">
                Sign In
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="index.php" class="text-decoration-none small" style="color: #8C7355; letter-spacing: 1px;">&larr; Return to Showroom</a>
        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>