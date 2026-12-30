<?php
$pageTitle = "About Us — Tdcoroots | Our Story, Mission & Commitment to Quality";
$pageDescription = "Learn about Tdcoroots's story, mission, and unwavering commitment to natural sourcing, product authenticity, and premium quality wellness products.";
$activePage = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container position-relative">
    <span class="eyebrow">Our Story</span>
    <h1 class="section-title mt-2">About Tdcoroots</h1>
    <p class="section-subtitle mx-auto">Rooted in nature. Guided by purity. Devoted to your wellness journey.</p>
  </div>
</section>

<!-- ================= STORY ================= -->
<section class="bg-cream">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-scale order-2 order-lg-1">
        <div class="row g-3">
          <div class="col-7">
            <img src="<?= h(resolve_image(null, 'Our Story', 0)) ?>" class="img-fluid" style="border-radius: var(--radius-lg); aspect-ratio: 3/4; object-fit: cover;">
          </div>
          <div class="col-5 d-flex align-items-end">
            <img src="<?= h(resolve_image(null, 'Handcrafted', 4)) ?>" class="img-fluid" style="border-radius: var(--radius-lg); aspect-ratio: 3/4; object-fit: cover;">
          </div>
        </div>
      </div>
      <div class="col-lg-6 order-1 order-lg-2 reveal">
        <span class="eyebrow">How It Began</span>
        <h2 class="section-title mt-2">A Journey Rooted in Nature's Wisdom</h2>
        <p class="text-muted">Tdcoroots was born from a simple belief: that nature already holds the answers to true wellness. What started as a small passion project — foraging and formulating functional mushroom extracts for family and friends — has grown into a trusted global wellness brand.</p>
        <p class="text-muted">Every product we create carries forward that same founding intention: purity without compromise, sourced with respect for the earth, and crafted for people who refuse to settle for anything less than the best nature has to offer.</p>
        <div class="d-flex gap-4 mt-4">
          <div><strong class="d-block stat-num" style="font-size:1.8rem;">2018</strong><span class="text-muted small">Founded</span></div>
          <div><strong class="d-block stat-num" style="font-size:1.8rem;">40+</strong><span class="text-muted small">Countries</span></div>
          <div><strong class="d-block stat-num" style="font-size:1.8rem;">15k+</strong><span class="text-muted small">Customers</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= MISSION & VISION ================= -->
<section class="bg-cream-dark">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6 reveal">
        <div class="testimonial-card h-100">
          <div class="feature-icon-box"><i class="bi bi-bullseye"></i></div>
          <h3 class="h3">Our Mission</h3>
          <p class="text-muted mb-0">To make premium, natural wellness accessible to everyone — by crafting products that honor traditional wisdom while meeting the highest standards of modern purity and safety testing.</p>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <div class="testimonial-card h-100">
          <div class="feature-icon-box"><i class="bi bi-eye"></i></div>
          <h3 class="h3">Our Vision</h3>
          <p class="text-muted mb-0">To become the world's most trusted natural wellness brand — recognized for authenticity, sustainability, and a genuine commitment to improving lives through the power of nature.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="bg-cream">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Our Promise</span>
      <h2 class="section-title mt-2">Why Choose Us</h2>
    </div>
    <div class="row g-4">
      <?php
      $why = [
        ['icon' => 'bi-globe-americas', 'title' => 'Natural Sourcing', 'desc' => 'We partner directly with trusted growers and foragers who share our commitment to sustainable, ethical harvesting practices.'],
        ['icon' => 'bi-award', 'title' => 'Product Authenticity', 'desc' => 'Every product is precisely what it claims to be — no dilution, no substitution, no shortcuts. Just authentic, potent formulations.'],
        ['icon' => 'bi-clipboard2-check', 'title' => 'Commitment to Quality', 'desc' => 'From raw material sourcing to final packaging, every step is quality-controlled and independently verified for your peace of mind.'],
      ];
      foreach ($why as $i => $w):
      ?>
      <div class="col-md-4 reveal feature-card" style="transition-delay: <?= $i * 0.1 ?>s;">
        <div class="feature-icon-box"><i class="bi <?= $w['icon'] ?>"></i></div>
        <h4 class="h5"><?= $w['title'] ?></h4>
        <p class="text-muted small"><?= $w['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="bg-olive">
  <div class="container text-center reveal">
    <span class="eyebrow" style="color:#D3E2C9;">Ready to Begin?</span>
    <h2 class="section-title mt-2 text-white">Experience the Tdcoroots Difference</h2>
    <p class="mb-4" style="color:rgba(255,255,255,0.85);">Explore our full collection of premium natural wellness products today.</p>
    <a href="<?= SITE_URL ?>/shop.php" class="btn-luxury btn-luxury-light">Shop Now <i class="bi bi-arrow-right"></i></a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
