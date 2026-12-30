<?php
require_once __DIR__ . '/../../includes/functions.php';
require_admin_login();
$admin = $_SESSION[ADMIN_SESSION_KEY];
$adminActive = $adminActive ?? '';
$adminPageTitle = $adminPageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($adminPageTitle) ?> — Tdcoroots Admin</title>
<meta name="robots" content="noindex, nofollow">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/admin/assets/admin.css">
</head>
<body class="admin-body">

<aside class="adm-sidebar" id="admSidebar">
  <a href="<?= SITE_URL ?>/admin/index.php" class="brand-logo d-block mb-4">Tdco<span>roots</span></a>
  <div class="adm-nav-label">Overview</div>
  <a href="<?= SITE_URL ?>/admin/index.php" class="adm-nav-link <?= $adminActive === 'dashboard' ? 'active' : '' ?>"><i class="bi bi-grid-1x2"></i> Dashboard</a>

  <div class="adm-nav-label">Catalog</div>
  <a href="<?= SITE_URL ?>/admin/products.php" class="adm-nav-link <?= $adminActive === 'products' ? 'active' : '' ?>"><i class="bi bi-box-seam"></i> Products</a>
  <a href="<?= SITE_URL ?>/admin/categories.php" class="adm-nav-link <?= $adminActive === 'categories' ? 'active' : '' ?>"><i class="bi bi-tags"></i> Categories</a>

  <div class="adm-nav-label">Sales</div>
  <a href="<?= SITE_URL ?>/admin/orders.php" class="adm-nav-link <?= $adminActive === 'orders' ? 'active' : '' ?>"><i class="bi bi-receipt"></i> Orders</a>
  <a href="<?= SITE_URL ?>/admin/customers.php" class="adm-nav-link <?= $adminActive === 'customers' ? 'active' : '' ?>"><i class="bi bi-people"></i> Customers</a>

  <div class="adm-nav-label">Engagement</div>
  <a href="<?= SITE_URL ?>/admin/testimonials.php" class="adm-nav-link <?= $adminActive === 'testimonials' ? 'active' : '' ?>"><i class="bi bi-chat-quote"></i> Testimonials</a>
  <a href="<?= SITE_URL ?>/admin/messages.php" class="adm-nav-link <?= $adminActive === 'messages' ? 'active' : '' ?>"><i class="bi bi-envelope"></i> Messages</a>
  <a href="<?= SITE_URL ?>/admin/subscribers.php" class="adm-nav-link <?= $adminActive === 'subscribers' ? 'active' : '' ?>"><i class="bi bi-newspaper"></i> Subscribers</a>

  <div class="adm-nav-label">Settings</div>
  <a href="<?= SITE_URL ?>/admin/settings.php" class="adm-nav-link <?= $adminActive === 'settings' ? 'active' : '' ?>"><i class="bi bi-gear"></i> Site Settings</a>

  <div class="adm-nav-label">Account</div>
  <a href="<?= SITE_URL ?>/index.php" target="_blank" class="adm-nav-link"><i class="bi bi-box-arrow-up-right"></i> View Website</a>
  <a href="<?= SITE_URL ?>/admin/logout.php" class="adm-nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
</aside>

<main class="adm-main">
  <div class="adm-topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="adm-mobile-toggle adm-btn adm-btn-outline adm-btn-icon" id="admSidebarToggle"><i class="bi bi-list"></i></button>
      <h1 class="adm-page-title"><?= h($adminPageTitle) ?></h1>
    </div>
    <div class="d-flex align-items-center gap-2">
      <div class="text-end d-none d-sm-block">
        <div class="fw-semibold small"><?= h($admin['name']) ?></div>
        <div class="text-muted" style="font-size:0.75rem;"><?= h($admin['role']) ?></div>
      </div>
      <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;background:var(--adm-accent);color:#fff;font-weight:600;"><?= h(strtoupper(substr($admin['name'],0,1))) ?></div>
    </div>
  </div>
