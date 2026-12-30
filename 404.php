<?php
header('HTTP/1.1 404 Not Found');
$pageTitle = "Page Not Found — Tdcoroots";
$pageDescription = "The page you're looking for could not be found.";
require_once __DIR__ . '/includes/header.php';
?>
<section class="py-5" style="min-height: 70vh; display:flex; align-items:center;">
  <div class="container empty-state">
    <div class="empty-state-icon"><i class="bi bi-signpost-split"></i></div>
    <h1 class="section-title">404</h1>
    <h3 class="mb-3">Page Not Found</h3>
    <p class="text-muted">The page you are looking for might have been removed, renamed, or is temporarily unavailable.</p>
    <div class="d-flex gap-3 justify-content-center mt-4">
      <a href="<?= SITE_URL ?>/index.php" class="btn-luxury btn-luxury-primary">Back to Home</a>
      <a href="<?= SITE_URL ?>/shop.php" class="btn-luxury btn-luxury-outline">Shop Products</a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
