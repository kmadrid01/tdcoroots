<?php
require_once __DIR__ . '/../includes/functions.php';

if (is_admin_logged_in()) {
    redirect(SITE_URL . '/admin/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid session. Please try again.';
    } else {
        $email = clean_input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM admin_users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION[ADMIN_SESSION_KEY] = [
                'id' => $admin['id'],
                'name' => $admin['name'],
                'email' => $admin['email'],
                'role' => $admin['role'],
            ];
            redirect(SITE_URL . '/admin/index.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Tdcoroots</title>
<meta name="robots" content="noindex, nofollow">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<style>
body { min-height: 100vh; display:flex; align-items:center; justify-content:center; background: var(--gradient-hero); }
.login-box { background: rgba(255,255,255,0.85); backdrop-filter: blur(16px); border-radius: var(--radius-lg); padding: 3rem; max-width: 420px; width: 100%; box-shadow: var(--shadow-strong); }
</style>
</head>
<body>
<div class="login-box">
  <div class="text-center mb-4">
    <a href="<?= SITE_URL ?>/index.php" class="brand-logo">Tdco<span>roots</span></a>
    <p class="text-muted small mt-2 mb-0">Admin Dashboard</p>
  </div>
  <?php if ($error): ?>
  <div class="alert alert-danger py-2 small"><?= h($error) ?></div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <div class="mb-3">
      <label class="form-label-shaw">Email Address</label>
      <input type="email" name="email" class="form-control form-control-shaw" required autofocus>
    </div>
    <div class="mb-4">
      <label class="form-label-shaw">Password</label>
      <input type="password" name="password" class="form-control form-control-shaw" required>
    </div>
    <button type="submit" class="btn-luxury btn-luxury-primary w-100">Sign In <i class="bi bi-box-arrow-in-right"></i></button>
  </form>
  <p class="text-center text-muted small mt-4 mb-0"><a href="<?= SITE_URL ?>/index.php">&larr; Back to website</a></p>
</div>
</body>
</html>
