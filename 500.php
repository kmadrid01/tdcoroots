<?php
header('HTTP/1.1 500 Internal Server Error');
$pageTitle = "Server Error — Tdcoroots";
$pageDescription = "Something went wrong on our end.";
require_once __DIR__ . '/includes/header.php';
?>
<section class="py-5" style="min-height: 70vh; display:flex; align-items:center;">
  <div class="container empty-state">
    <div class="empty-state-icon"><i class="bi bi-exclamation-triangle"></i></div>
    <h1 class="section-title">500</h1>
    <h3 class="mb-3">Something Went Wrong</h3>
    <p class="text-muted">We're experiencing a technical issue. Please try again shortly, or contact us directly.</p>
    <div class="d-flex gap-3 justify-content-center mt-4">
      <a href="<?= SITE_URL ?>/index.php" class="btn-luxury btn-luxury-primary">Back to Home</a>
      <a href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" class="btn-luxury btn-whatsapp">Contact Support</a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
