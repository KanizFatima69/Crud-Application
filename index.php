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
    <title>Amora Jewels | Adorn Yourself In Elegance</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        :root {
            --cream-bg: #F9F0E6;
            --cream-soft: #FDF8F2;
            --espresso: #3B281E;
            --espresso-muted: #6E5546;
            --gold: #C69C43;
            --gold-dark: #A67C2E;
            --border-sand: #E6D5C3;
        }
        body {
            background-color: var(--cream-bg);
            color: var(--espresso);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden;
        }
        .serif-font {
            font-family: Georgia, 'Times New Roman', serif;
        }
        /* Navbar */
        .serenity-nav {
            background-color: var(--cream-bg);
            padding: 1.5rem 0;
        }
        .brand-mark {
            font-family: Georgia, 'Times New Roman', serif;
            font-style: italic;
            font-size: 1.4rem;
            color: var(--espresso);
            text-decoration: none;
            letter-spacing: 0.5px;
        }
        .nav-link-custom {
            color: var(--espresso);
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            transition: color 0.2s;
        }
        .nav-link-custom:hover {
            color: var(--gold-dark);
        }
        /* Hero */
        .hero-section {
            padding: 2.5rem 0 4rem;
            text-align: center;
        }
        .hero-sub {
            font-family: Georgia, 'Times New Roman', serif;
            font-style: italic;
            font-size: 1.5rem;
            color: var(--espresso);
            margin-bottom: 0.25rem;
        }
        .hero-title {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: clamp(2.2rem, 5vw, 3.6rem);
            font-weight: 400;
            color: var(--espresso);
            margin-bottom: 2.2rem;
            letter-spacing: -0.5px;
        }
        .hero-banner-wrap {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
            background-color: #E8D7C3;
        }
        .hero-banner-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hero-meta-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            font-size: 0.85rem;
            color: var(--espresso-muted);
        }
        .link-arrow {
            color: var(--espresso);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.88rem;
            border-bottom: 1px solid var(--gold);
            padding-bottom: 2px;
            transition: color 0.2s;
        }
        .link-arrow:hover {
            color: var(--gold-dark);
        }
        /* Overlapping Image Editorial Section */
        .editorial-section {
            padding: 5rem 0;
        }
        .overlap-grid {
            position: relative;
            min-height: 380px;
        }
        .overlap-img-1 {
            width: 68%;
            height: 290px;
            object-fit: cover;
            box-shadow: 0 12px 30px rgba(59, 40, 30, 0.08);
        }
        .overlap-img-2 {
            position: absolute;
            right: 4%;
            bottom: 0;
            width: 55%;
            height: 230px;
            object-fit: cover;
            border: 8px solid var(--cream-bg);
            box-shadow: 0 12px 30px rgba(59, 40, 30, 0.12);
        }
        .overlap-frame {
            position: absolute;
            left: 18%;
            bottom: 20px;
            width: 60%;
            height: 200px;
            border: 1px solid var(--border-sand);
            z-index: -1;
        }
        /* Product Cards */
        .product-card {
            background-color: var(--cream-soft);
            border: 1px solid var(--border-sand);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(59, 40, 30, 0.08);
        }
        .product-price {
            font-family: Georgia, 'Times New Roman', serif;
            color: var(--gold-dark);
            font-size: 1.35rem;
        }
        /* Footer */
        .serenity-footer {
            background-color: #6B5141;
            color: #F3E6D8;
            padding: 2.5rem 0;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Minimal Top Navbar -->
<nav class="serenity-nav">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="index.php" class="brand-mark">Amora Jewels</a>
        <div class="d-flex align-items-center gap-4">
            <a href="#home" class="nav-link-custom d-none d-md-inline">Home</a>
            <a href="#about" class="nav-link-custom d-none d-md-inline">About Us</a>
            <a href="#collection" class="nav-link-custom d-none d-md-inline">Collection</a>
            <?php if (!empty($_SESSION['admin_id'])): ?>
                <a href="admin.php" class="nav-link-custom fw-semibold" style="color: var(--gold-dark);">Dashboard</a>
                <a href="logout.php" class="btn btn-sm rounded-0 px-3" style="background-color: var(--espresso); color: var(--cream-bg); font-size: 0.78rem;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-sm rounded-0 px-3" style="border: 1px solid var(--gold); color: var(--espresso); font-size: 0.78rem;">Admin Portal</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Section (Serenity Layout) -->
<section id="home" class="hero-section">
    <div class="container">
        <p class="hero-sub">Amora Jewels</p>
        <h1 class="hero-title">Adorn Yourself In Elegance</h1>

        <div class="hero-banner-wrap">
            <!-- Apni custom hero image lagani ho to src="assets/img/hero.jpg" kar dein -->
            <img src="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=1400&q=80" alt="Permanent Gold Bracelets">
        </div>

        <div class="hero-meta-bar">
            <span>Discover timeless permanent bracelets welded for everyday elegance.</span>
            <a href="#collection" class="link-arrow">Shop Now &rarr;</a>
        </div>
    </div>
</section>

<!-- Editorial Overlapping Section -->
<section id="about" class="editorial-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="overlap-grid">
                    <div class="overlap-frame"></div>
                    <!-- Apni images lagani hon to src change kar lein -->
                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80" class="overlap-img-1" alt="Gold Necklace and Bracelet">
                    <img src="https://images.unsplash.com/photo-1602173574767-37ac01994b2a?auto=format&fit=crop&w=800&q=80" class="overlap-img-2" alt="Dainty Permanent Chain">
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="serif-font mb-3" style="font-size: 2.3rem; font-weight: 400; line-height: 1.25;">
                    Exploring The Beauty<br>Of Adornments
                </h2>
                <p class="mb-4" style="color: var(--espresso-muted); line-height: 1.8; font-size: 0.95rem;">
                    At Amora Jewels, every permanent bracelet, anklet, and necklace is custom-fitted to your wrist and seamlessly micro-welded without a clasp. Crafted in 14k gold filled, solid gold, and sterling silver so your shine never fades.
                </p>
                <a href="#collection" class="link-arrow">Read More &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Permanent Bracelets & Products Grid -->
<main id="collection" class="container my-5 pb-5 flex-grow-1">
    <div class="text-center mb-5">
        <p class="text-uppercase mb-1" style="color: var(--gold-dark); letter-spacing: 3px; font-size: 0.72rem;">Our Vault</p>
        <h2 class="serif-font" style="font-size: 2.2rem; font-weight: 400;">Permanent Collection</h2>
    </div>

    <div class="row g-4">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <p style="color: var(--espresso-muted);">No products available right now.</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="product-card h-100 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase" style="color: var(--espresso-muted); letter-spacing: 2px; font-size: 0.68rem;">
                                <?= htmlspecialchars($item['category']) ?>
                            </span>
                            <?php if ($item['status'] === 'Low Stock'): ?>
                                <span class="badge rounded-0" style="background-color: #F6E4BE; color: #8A5D12; font-weight: 500; font-size: 0.65rem;">Low Stock</span>
                            <?php else: ?>
                                <span class="badge rounded-0" style="background-color: #E7EFE8; color: #2D5A36; font-weight: 500; font-size: 0.65rem;">Available</span>
                            <?php endif; ?>
                        </div>

                        <h5 class="serif-font mb-3" style="font-size: 1.28rem; color: var(--espresso);">
                            <?= htmlspecialchars($item['name']) ?>
                        </h5>

                        <div class="small mb-4" style="color: var(--espresso-muted); line-height: 1.9;">
                            <div class="d-flex justify-content-between border-bottom pb-1" style="border-color: var(--border-sand) !important;">
                                <span>SKU</span><span style="color: var(--espresso);"><?= htmlspecialchars($item['sku']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-1" style="border-color: var(--border-sand) !important;">
                                <span>Metal</span><span style="color: var(--espresso);"><?= htmlspecialchars($item['metal_type']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span>Chain</span><span style="color: var(--espresso);"><?= htmlspecialchars($item['chain_style']) ?> (<?= htmlspecialchars($item['length_inches']) ?>")</span>
                            </div>
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-end pt-3" style="border-top: 1px solid var(--border-sand);">
                            <span class="product-price">$<?= number_format($item['price'], 2) ?></span>
                            <span class="small" style="color: var(--espresso-muted);"><?= (int)$item['stock_qty'] ?> in stock</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<!-- Footer -->
<footer class="serenity-footer mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <span class="brand-mark" style="color: #F9F0E6;">Amora Jewels</span>
        <small style="color: #E6D5C3;">&copy; <?= date('Y') ?> Amora Jewels. Fine Permanent Jewellery Studio.</small>
    </div>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>