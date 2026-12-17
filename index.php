<?php
require 'db.php';
$products = $pdo->query("SELECT * FROM products WHERE status='Active' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$e = fn($v) => htmlspecialchars($v ?? '', ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth" style="scroll-behavior:smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TechNest — Electronics &amp; Gadgets Store</title>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100" style="font-family:'Instrument Sans',sans-serif">

<nav class="navbar navbar-dark bg-dark sticky-top shadow-sm">
  <div class="container py-1">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="#" style="font-family:'Red Hat Text',sans-serif">
      <i class="bi bi-cpu-fill" style="color:#87A9FF"></i> TechNest
    </a>
    <a class="btn btn-outline-light btn-sm" href="login.php"><i class="bi bi-shield-lock me-1"></i> Admin Login</a>
  </div>
</nav>

<header class="text-white py-5" style="background:#0057CD">
  <div class="container py-4">
    <h1 class="display-5 fw-bold col-lg-7 px-0" style="font-family:'Red Hat Text',sans-serif">Smart Electronics Built for Everyday Flow</h1>
    <p class="fs-5 col-lg-7 px-0 mb-4">Discover curated wireless audio, wearables, mechanical keyboards, and fast-charging essentials tested for reliability and modern workspaces.</p>
    <a href="#our-products" class="btn btn-light fw-semibold text-primary px-4">Shop Now <i class="bi bi-arrow-down ms-1"></i></a>
  </div>
</header>

<main class="flex-grow-1">
<section id="our-products" class="container py-5">
  <div class="d-flex flex-wrap justify-content-between align-items-baseline mb-4">
    <h2 class="fw-bold mb-0" style="font-family:'Red Hat Text',sans-serif">Our Products</h2>
    <span class="text-secondary">Showing <?= count($products) ?> featured gadgets</span>
  </div>

  <div class="row g-4">
    <?php if (!$products): ?><p class="text-center text-muted">No products available right now.</p><?php endif; ?>
    <?php foreach ($products as $p): ?>
    <div class="col-12 col-md-6 col-lg-3">
      <article class="card h-100 border shadow-sm overflow-hidden" style="border-radius:12px">
        <div class="ratio ratio-1x1 bg-light">
          <img src="<?= $e($p['image_url']) ?>" alt="<?= $e($p['name']) ?>" class="w-100 h-100" style="object-fit:cover"
               onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22><rect width=%22100%%22 height=%22100%%22 fill=%22%23e9ecef%22/></svg>'">
        </div>
        <div class="card-body d-flex flex-column gap-2">
          <div class="d-flex justify-content-between align-items-center">
            <span class="badge bg-primary-subtle text-primary-emphasis"><?= $e($p['category']) ?></span>
            <small class="text-secondary">★ <?= $e($p['rating']) ?></small>
          </div>
          <div>
            <h3 class="h6 fw-bold mb-0" style="font-family:'Red Hat Text',sans-serif"><?= $e($p['name']) ?></h3>
            <small class="text-secondary"><?= $e($p['brand']) ?></small>
          </div>
          <p class="small text-secondary mb-2"><?= $e($p['description']) ?></p>
          <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
            <span class="fs-5 fw-bold text-primary">$<?= number_format($p['price'], 2) ?></span>
            <?php if ($p['stock'] > 0): ?>
              <span class="badge rounded-pill bg-success">In stock</span>
            <?php else: ?>
              <span class="badge rounded-pill bg-danger">Out of stock</span>
            <?php endif; ?>
          </div>
        </div>
      </article>
    </div>
    <?php endforeach; ?>
  </div>
</section>
</main>

<footer class="bg-dark text-white-50 text-center py-3 small">&copy; <?= date('Y') ?> TechNest. All rights reserved.</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
