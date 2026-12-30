<?php
$pageTitle = "Tdcoroots — Premium Natural Mushroom & Herbal Wellness";
$pageDescription = "Discover Tdcoroots's premium natural mushroom extracts, herbal supplements, and wellness essentials. Sustainably sourced, third-party tested, crafted for purity.";
$activePage = 'home';
require_once __DIR__ . '/includes/header.php';

$featured = get_products(['featured' => true, 'limit' => 6]);
$bestsellers = get_products(['bestseller' => true, 'limit' => 8]);
$latest = get_products(['sort' => 'newest', 'limit' => 8]);
$testimonials = get_testimonials();
?>

<!-- ================= HERO ================= -->
<section class="hero-shaw">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 hero-content">
        <span class="eyebrow"><i class="bi bi-flower2"></i> 100% Natural &middot; Third-Party Tested</span>
        <h1 class="hero-title mt-3">Nature's Purest Path to <em>Radiant</em> Wellness</h1>
        <p class="hero-lede">Premium mushroom extracts and herbal formulations, sustainably sourced and crafted with uncompromising purity designed to elevate your everyday vitality.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= SITE_URL ?>/shop.php" class="btn-luxury btn-luxury-primary">Shop Collection <i class="bi bi-arrow-right"></i></a>
          <a href="<?= SITE_URL ?>/about.php" class="btn-luxury btn-luxury-outline">Our Story</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="position-relative">
          <div class="hero-image">
            <img src="<?= h(resolve_image('placeholder-elderberry-immune-tincture-1.jpg', 'Elderberry Immune Tincture')) ?>" alt="Elderberry Immune Tincture — Tdcoroots Hero" loading="eager">
          </div>
          <div class="floating-badge b1 d-none d-lg-block">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-patch-check-fill text-success fs-4"></i>
              <div><strong class="d-block">Lab Verified</strong><small class="text-muted">Purity Guaranteed</small></div>
            </div>
          </div>
          <div class="floating-badge b2 d-none d-lg-block">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-truck fs-4" style="color:var(--clr-clay);"></i>
              <div><strong class="d-block">Global Shipping</strong><small class="text-muted">Fast & Reliable</small></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= STATS STRIP ================= -->
<div class="stat-strip bg-cream py-4">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-6 col-md-3"><div class="stat-num">15k+</div><div class="stat-label">Happy Customers</div></div>
      <div class="col-6 col-md-3"><div class="stat-num">100%</div><div class="stat-label">Natural Ingredients</div></div>
      <div class="col-6 col-md-3"><div class="stat-num">40+</div><div class="stat-label">Countries Served</div></div>
      <div class="col-6 col-md-3"><div class="stat-num">4.9<i class="bi bi-star-fill fs-6"></i></div><div class="stat-label">Average Rating</div></div>
    </div>
  </div>
</div>

<!-- ================= SHOP BY CATEGORY ================= -->
<section class="bg-cream">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Curated Collections</span>
      <h2 class="section-title mt-2">Shop by Category</h2>
      <p class="section-subtitle mx-auto">Explore our thoughtfully curated range of natural wellness essentials.</p>
    </div>
    <div class="row g-4">
      <?php $categories = get_categories(); foreach ($categories as $i => $cat):
        $count = count_products(['category' => $cat['slug']]);
      ?>
      <div class="col-6 col-lg-<?= $i < 2 ? '6' : '4' ?> reveal-scale">
        <a href="<?= SITE_URL ?>/shop.php?category=<?= h($cat['slug']) ?>" class="cat-card">
          <img src="<?= h(resolve_image($cat['image'], $cat['name'], $i)) ?>" alt="<?= h($cat['name']) ?>" loading="lazy">
          <div class="cat-card-overlay">
            <div>
              <h3 class="cat-card-title"><?= h($cat['name']) ?></h3>
              <span class="cat-card-count"><?= $count ?> Products</span>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= FEATURED PRODUCTS ================= -->
<section class="bg-cream-dark">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-5 reveal">
      <div>
        <span class="eyebrow">Handpicked For You</span>
        <h2 class="section-title mt-2">Featured Products</h2>
      </div>
      <a href="<?= SITE_URL ?>/shop.php?filter=featured" class="btn-luxury btn-luxury-outline d-none d-md-inline-flex">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($featured as $i => $p): ?>
      <div class="col-6 col-lg-4 reveal" style="transition-delay: <?= $i * 0.08 ?>s;">
        <?php include __DIR__ . '/includes/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="bg-cream">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">The Tdcoroots Difference</span>
      <h2 class="section-title mt-2">Why Choose Tdcoroots</h2>
      <p class="section-subtitle mx-auto">We obsess over quality so you can trust every bottle, capsule, and drop.</p>
    </div>
    <div class="row g-4">
      <?php
      $features = [
        ['icon' => 'bi-flower1', 'title' => 'Sustainably Sourced', 'desc' => 'Our ingredients are grown and harvested with respect for the earth and its ecosystems.'],
        ['icon' => 'bi-patch-check', 'title' => 'Third-Party Tested', 'desc' => 'Every batch is independently tested for purity, potency, and safety before it reaches you.'],
        ['icon' => 'bi-gem', 'title' => 'Premium Extraction', 'desc' => 'Dual-extraction methods preserve the full spectrum of beneficial compounds.'],
        ['icon' => 'bi-shield-check', 'title' => 'No Fillers, Ever', 'desc' => 'Clean formulations free from artificial additives, fillers, and unnecessary ingredients.'],
      ];
      foreach ($features as $i => $f):
      ?>
      <div class="col-md-6 col-lg-3 reveal feature-card" style="transition-delay: <?= $i * 0.08 ?>s;">
        <div class="feature-icon-box"><i class="bi <?= $f['icon'] ?>"></i></div>
        <h4 class="h5"><?= $f['title'] ?></h4>
        <p class="text-muted small"><?= $f['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= BENEFITS OF NATURAL PRODUCTS ================= -->
<section class="bg-olive">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        <span class="eyebrow" style="color:#D3E2C9;">Rooted in Nature</span>
        <h2 class="section-title mt-2">The Benefits of Going Natural</h2>
        <p class="mb-4" style="color:rgba(255,255,255,0.85);">When you choose natural, you choose ingredients your body recognizes — free from synthetic chemicals, harsh additives, and unnecessary processing.</p>
        <ul class="list-unstyled d-flex flex-column gap-3">
          <?php $benefits = ['Gentle on your body, powerful in results', 'Rich in bioavailable nutrients & antioxidants', 'Environmentally responsible sourcing', 'Time-tested wisdom backed by modern science']; ?>
          <?php foreach ($benefits as $b): ?>
          <li class="d-flex gap-3 align-items-start">
            <i class="bi bi-check-circle-fill fs-5" style="color:#D3E2C9;"></i>
            <span style="color:rgba(255,255,255,0.9);"><?= $b ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="col-lg-6 reveal-scale">
        <img src="<?= h(resolve_image(null, 'Natural Roots', 3)) ?>" alt="Natural ingredients" class="img-fluid rounded-4 shadow" style="border-radius: var(--radius-lg) !important;">
      </div>
    </div>
  </div>
</section>

<!-- ================= BEST SELLERS / LATEST TABS ================= -->
<section class="bg-cream">
  <div class="container">
    <div class="text-center mb-4 reveal">
      <span class="eyebrow">Loved by Customers</span>
      <h2 class="section-title mt-2">Discover Our Products</h2>
    </div>
    <div class="d-flex justify-content-center mb-5 reveal" data-tab-group="products">
      <div class="shaw-tabs">
        <button class="shaw-tab-btn active" data-target="bestsellers">Best Sellers</button>
        <button class="shaw-tab-btn" data-target="latest">Latest Arrivals</button>
      </div>
    </div>
    <div class="row g-4" data-tab-panel="bestsellers" data-panel-group="products">
      <?php foreach ($bestsellers as $i => $p): ?>
      <div class="col-6 col-lg-3 reveal" style="transition-delay: <?= $i * 0.06 ?>s;">
        <?php include __DIR__ . '/includes/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="row g-4" data-tab-panel="latest" data-panel-group="products" style="display:none;">
      <?php foreach ($latest as $i => $p): ?>
      <div class="col-6 col-lg-3 reveal" style="transition-delay: <?= $i * 0.06 ?>s;">
        <?php include __DIR__ . '/includes/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5 reveal">
      <a href="<?= SITE_URL ?>/shop.php" class="btn-luxury btn-luxury-primary">Explore Full Shop <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ================= TESTIMONIALS ================= -->
<section class="bg-cream-dark" id="testimonials">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Customer Stories</span>
      <h2 class="section-title mt-2">What Our Customers Say</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($testimonials as $i => $t): ?>
      <div class="col-md-6 col-lg-3 reveal" style="transition-delay: <?= $i * 0.08 ?>s;">
        <div class="testimonial-card">
          <div class="rating-stars mb-3">
            <?php for ($s = 0; $s < $t['rating']; $s++) echo '<i class="bi bi-star-fill"></i>'; ?>
          </div>
          <p class="testimonial-quote">&ldquo;<?= h($t['message']) ?>&rdquo;</p>
          <div class="d-flex align-items-center gap-3 mt-4">
            <img src="<?= h(resolve_image(null, $t['customer_name'], $i)) ?>" alt="<?= h($t['customer_name']) ?>" class="testimonial-avatar">
            <div>
              <strong class="d-block small"><?= h($t['customer_name']) ?></strong>
              <span class="text-muted" style="font-size:0.78rem;"><?= h($t['customer_location']) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= INSTAGRAM GALLERY ================= -->
<section class="bg-cream">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">@Tdcoroots</span>
      <h2 class="section-title mt-2">Follow Our Journey</h2>
    </div>
    <div class="row g-3">
      <?php for ($i = 0; $i < 6; $i++): ?>
      <div class="col-6 col-md-2 reveal-scale">
        <a href="#" class="insta-item">
          <img src="<?= h(resolve_image(null, 'Gallery', $i)) ?>" alt="Instagram post" loading="lazy">
          <div class="insta-overlay"><i class="bi bi-instagram"></i></div>
        </a>
      </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="bg-cream-dark" id="faq">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5 reveal">
        <span class="eyebrow">Got Questions?</span>
        <h2 class="section-title mt-2">Frequently Asked Questions</h2>
        <p class="section-subtitle">Can't find the answer you're looking for? Reach out via WhatsApp or Telegram — our team is happy to help.</p>
        <div class="d-flex gap-3 mt-4">
          <a href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" class="btn-luxury btn-whatsapp"><i class="bi bi-whatsapp"></i> Chat Now</a>
        </div>
      </div>
      <div class="col-lg-7 reveal">
        <?php
        $faqs = [
          ['q' => 'Are your products 100% natural?', 'a' => 'Yes. All Tdcoroots products are formulated with 100% natural ingredients. No synthetic fillers, artificial colors, or unnecessary additives.'],
          ['q' => 'How do I place an order?', 'a' => 'Simply add products to your cart, proceed to checkout, and complete your order via WhatsApp or Telegram.'],
          ['q' => 'Are your products third-party tested?', 'a' => 'Absolutely. Every batch undergoes rigorous third-party testing for purity, potency, and safety before release.'],
          ['q' => 'How long does shipping take?', 'a' => 'Delivery times vary by destination, typically 4-14 business days. Our team will confirm exact timelines when you place your order.'],
        ];
        foreach ($faqs as $i => $faq):
        ?>
        <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
          <div class="faq-question">
            <span><?= h($faq['q']) ?></span>
            <i class="bi bi-plus faq-icon fs-4"></i>
          </div>
          <div class="faq-answer"><?= h($faq['a']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ================= NEWSLETTER ================= -->
<section class="bg-cream">
  <div class="container">
    <div class="newsletter-box reveal-scale">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <span class="eyebrow" style="color:#D3E2C9;">Stay Connected</span>
          <h2 class="section-title mt-2 text-white">Join Our Wellness Circle</h2>
          <p style="color:rgba(255,255,255,0.85);" class="mb-0">Subscribe for exclusive offers, wellness tips, and early access to new arrivals.</p>
        </div>
        <div class="col-lg-6">
          <form id="newsletterForm" class="newsletter-input-group">
            <input type="email" name="email" placeholder="Enter your email address" required>
            <button type="submit" class="btn-luxury btn-luxury-light">Subscribe</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= CONTACT ================= -->
<section class="bg-cream-dark" id="contact">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5 reveal">
        <span class="eyebrow">Reach Out</span>
        <h2 class="section-title mt-2">Get In Touch</h2>
        <p class="section-subtitle mb-4">Have a question about our products or your order? We'd love to hear from you.</p>
        <ul class="list-unstyled d-flex flex-column gap-4">
          <li class="d-flex gap-3 align-items-center">
            <div class="feature-icon-box mb-0"><i class="bi bi-envelope"></i></div>
            <div><strong class="d-block">Email</strong><a href="mailto:<?= SITE_EMAIL ?>" class="text-muted"><?= SITE_EMAIL ?></a></div>
          </li>
          <li class="d-flex gap-3 align-items-center">
            <div class="feature-icon-box mb-0"><i class="bi bi-whatsapp"></i></div>
            <div><strong class="d-block">WhatsApp</strong><a href="https://wa.me/<?= SITE_WHATSAPP ?>" class="text-muted"><?= SITE_WHATSAPP_DISPLAY ?></a></div>
          </li>
          <li class="d-flex gap-3 align-items-center">
            <div class="feature-icon-box mb-0"><i class="bi bi-telegram"></i></div>
            <div><strong class="d-block">Telegram</strong><a href="<?= SITE_TELEGRAM_URL ?>" class="text-muted">@Tdcoroots</a></div>
          </li>
        </ul>
      </div>
      <div class="col-lg-7 reveal">
        <div class="checkout-form-box">
          <form id="contactForm">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label-shaw">Full Name</label>
                <input type="text" name="name" class="form-control form-control-shaw" required>
              </div>
              <div class="col-md-6">
                <label class="form-label-shaw">Email Address</label>
                <input type="email" name="email" class="form-control form-control-shaw" required>
              </div>
              <div class="col-12">
                <label class="form-label-shaw">Subject</label>
                <input type="text" name="subject" class="form-control form-control-shaw">
              </div>
              <div class="col-12">
                <label class="form-label-shaw">Message</label>
                <textarea name="message" rows="4" class="form-control form-control-shaw" required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-luxury btn-luxury-primary w-100">Send Message <i class="bi bi-send"></i></button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
