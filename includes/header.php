<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? SITE_NAME . ' — Premium Natural Wellness';
$pageDescription = $pageDescription ?? 'Tdcoroots crafts premium natural mushroom extracts, herbal supplements, and wellness products sourced with integrity and backed by purity.';
$activePage = $activePage ?? '';
$pageRobots = $pageRobots ?? 'index, follow';
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$sitePath = parse_url(SITE_URL, PHP_URL_PATH) ?: '';
if ($sitePath && $sitePath !== '/' && str_starts_with($requestPath, $sitePath)) {
  $requestPath = substr($requestPath, strlen($sitePath)) ?: '/';
}
$canonicalPath = $requestPath === '/index.php' ? '/' : (rtrim($requestPath, '/') ?: '/');
$canonicalUrl = SITE_URL . $canonicalPath;
$categories = get_categories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($pageTitle) ?></title>
<meta name="description" content="<?= h($pageDescription) ?>">
<meta name="robots" content="<?= h($pageRobots) ?>">
<link rel="canonical" href="<?= h($canonicalUrl) ?>">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?= h($pageTitle) ?>">
<meta property="og:description" content="<?= h($pageDescription) ?>">
<meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
<meta property="og:url" content="<?= h($canonicalUrl) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= h($pageTitle) ?>">
<meta name="twitter:description" content="<?= h($pageDescription) ?>">

<link rel="icon" type="image/svg+xml" href="<?= SITE_URL ?>/assets/placeholder.php?text=T&w=64&h=64&seed=1">

<!-- Fonts & Icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">

<!-- Structured Data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "<?= h(SITE_NAME) ?>",
  "url": "<?= h(SITE_URL) ?>",
  "email": "<?= h(SITE_EMAIL) ?>",
  "sameAs": ["<?= h(SITE_TELEGRAM_URL) ?>"]
}
</script>
</head>
<body>

<div id="preloader"><div class="preloader-mark"></div></div>

<nav class="navbar navbar-expand-lg navbar-shaw navbar-glass" id="mainNavbar">
  <div class="container">
    <a class="brand-logo" href="<?= SITE_URL ?>/index.php">Tdco<span>roots</span></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <i class="bi bi-list fs-1"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link nav-link-shaw <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= SITE_URL ?>/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link nav-link-shaw <?= $activePage === 'shop' ? 'active' : '' ?>" href="<?= SITE_URL ?>/shop.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link nav-link-shaw <?= $activePage === 'about' ? 'active' : '' ?>" href="<?= SITE_URL ?>/about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link nav-link-shaw" href="<?= SITE_URL ?>/index.php#contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link nav-link-shaw" href="<?= SITE_URL ?>/index.php#faq">FAQ</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <a href="<?= SITE_URL ?>/shop.php" class="nav-icon-btn btn-sm-round d-none d-lg-inline-flex" title="Search &amp; Shop"><i class="bi bi-search"></i></a>
        <a href="<?= SITE_URL ?>/cart.php" class="nav-icon-btn btn-sm-round" title="Cart">
          <i class="bi bi-bag"></i>
          <span class="cart-badge" id="cartBadge" style="display:none;">0</span>
        </a>
      </div>
    </div>
  </div>
</nav>
