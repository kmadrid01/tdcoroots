<footer class="footer-shaw">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <a class="brand-logo d-inline-block mb-3" style="color:#fff" href="<?= SITE_URL ?>/index.php">Tdco<span>roots</span></a>
        <p class="mb-4" style="max-width:320px;">Premium natural mushroom extracts, herbal supplements, and wellness essentials — crafted with integrity, sourced with purpose.</p>
        <div class="d-flex gap-2">
          <a href="<?= SITE_TELEGRAM_URL ?>" target="_blank" class="social-icon-circle" title="Telegram"><i class="bi bi-telegram"></i></a>
          <a href="https://api.whatsapp.com/send?phone=<?= SITE_WHATSAPP ?>" target="_blank" class="social-icon-circle" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          <a href="mailto:<?= SITE_EMAIL ?>" class="social-icon-circle" title="Email"><i class="bi bi-envelope"></i></a>
          <a href="#" class="social-icon-circle" title="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-icon-circle" title="Facebook"><i class="bi bi-facebook"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-6">
        <h5>Shop</h5>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li><a href="<?= SITE_URL ?>/shop.php">All Products</a></li>
          <li><a href="<?= SITE_URL ?>/shop.php?filter=bestseller">Best Sellers</a></li>
          <li><a href="<?= SITE_URL ?>/shop.php?filter=featured">Featured</a></li>
          <li><a href="<?= SITE_URL ?>/shop.php?sort=newest">Latest</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-6">
        <h5>Company</h5>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li><a href="<?= SITE_URL ?>/about.php">About Us</a></li>
          <li><a href="<?= SITE_URL ?>/index.php#testimonials">Testimonials</a></li>
          <li><a href="<?= SITE_URL ?>/index.php#faq">FAQ</a></li>
          <li><a href="<?= SITE_URL ?>/index.php#contact">Contact</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h5>Get in Touch</h5>
        <ul class="list-unstyled d-flex flex-column gap-3">
          <li class="d-flex align-items-center gap-2"><i class="bi bi-envelope"></i> <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></li>
          <li class="d-flex align-items-center gap-2"><i class="bi bi-whatsapp"></i> <a href="https://api.whatsapp.com/send?phone=<?= SITE_WHATSAPP ?>" target="_blank"><?= SITE_WHATSAPP_DISPLAY ?></a></li>
          <li class="d-flex align-items-center gap-2"><i class="bi bi-telegram"></i> <a href="<?= SITE_TELEGRAM_URL ?>" target="_blank">@Tdcoroots</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center">
      <span>&copy; <?= date('Y') ?> Tdcoroots. All rights reserved.</span>
      <span>Crafted with care for natural wellness.</span>
    </div>
  </div>
</footer>

<div class="fab-stack">
  <button class="fab-top" id="fabTop" title="Back to top"><i class="bi bi-arrow-up"></i></button>
  <a href="<?= SITE_TELEGRAM_URL ?>" target="_blank" class="fab-btn fab-telegram" title="Chat on Telegram"><i class="bi bi-telegram"></i></a>
  <a href="https://api.whatsapp.com/send?phone=<?= SITE_WHATSAPP ?>&text=<?= rawurlencode('Hello Tdcoroots, I have a question about your products.') ?>" target="_blank" class="fab-btn fab-whatsapp" title="Chat on WhatsApp"><i class="bi bi-whatsapp"></i></a>
</div>

<div class="shaw-toast" id="shawToast"><i class="bi bi-check-circle-fill"></i> <span id="shawToastMsg">Added to cart</span></div>

<!-- Cookie Consent -->
<div id="cookieConsent" class="glass" style="position:fixed;bottom:0;left:0;right:0;z-index:2000;padding:1rem 1.5rem;display:none;">
  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
    <p class="mb-0 small">We use cookies to enhance your browsing experience and remember your cart. By continuing, you agree to our use of cookies.</p>
    <button class="btn-luxury btn-luxury-primary btn-sm" id="acceptCookies" style="padding:0.6rem 1.5rem;">Accept</button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const SITE_URL = "<?= SITE_URL ?>"; const DELIVERY_FEE = <?= DELIVERY_FEE ?>; const SITE_WHATSAPP = "<?= SITE_WHATSAPP ?>"; const SITE_TELEGRAM = "<?= SITE_TELEGRAM_USERNAME ?>";</script>
<script src="<?= SITE_URL ?>/assets/js/cart.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
