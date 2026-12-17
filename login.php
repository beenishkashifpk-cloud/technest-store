<?php
require 'db.php';
if (isset($_SESSION['admin'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $s = $pdo->prepare('SELECT id FROM admins WHERE username = ? AND password = SHA2(?, 256)');
  $s->execute([trim($_POST['username'] ?? ''), $_POST['password'] ?? '']);
  if ($row = $s->fetch()) {
    session_regenerate_id(true);
    $_SESSION['admin'] = $row['id'];
    header('Location: dashboard.php'); exit;
  }
  $error = 'Invalid username or password. Please verify your admin credentials.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login — TechNest</title>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light" style="font-family:'Instrument Sans',sans-serif">
<main class="container d-flex justify-content-center align-items-center min-vh-100 py-4">
  <section class="card shadow border w-100" style="max-width:440px;border-radius:12px">
    <div class="card-body p-4 p-md-5">
      <header class="text-center mb-4">
        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2 bg-primary-subtle text-primary" style="width:48px;height:48px">
          <i class="bi bi-shield-lock-fill fs-4"></i>
        </div>
        <h1 class="h4 fw-bold mb-1" style="font-family:'Red Hat Text',sans-serif">Admin Login</h1>
        <p class="small text-secondary mb-0">Sign in to manage the TechNest product catalog</p>
      </header>

      <?php if ($error): ?>
      <div class="alert alert-danger d-flex align-items-start gap-2 small" role="alert">
        <i class="bi bi-exclamation-circle-fill"></i><span><?= htmlspecialchars($error) ?></span>
      </div>
      <?php endif; ?>

      <form method="post" class="d-grid gap-3">
        <div>
          <label class="form-label fw-semibold small">Username</label>
          <input name="username" class="form-control" placeholder="admin" autocomplete="username" required autofocus>
        </div>
        <div>
          <label class="form-label fw-semibold small">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary fw-semibold">Login</button>
      </form>

      <div class="text-center mt-4 pt-3 border-top">
        <a href="index.php" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Back to store</a>
      </div>
    </div>
  </section>
</main>
</body>
</html>
