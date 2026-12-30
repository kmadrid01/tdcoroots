<?php
$pageTitle = "Checkout — Tdcoroots";
$pageDescription = "Complete your Tdcoroots order via WhatsApp or Telegram — no online payment required.";
$pageRobots = 'noindex, follow';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container position-relative">
    <span class="eyebrow">Almost There</span>
    <h1 class="section-title mt-2">Checkout</h1>
    <p class="section-subtitle mx-auto">Review your selected products and complete your order via WhatsApp or Telegram.</p>
  </div>
</section>

<section class="bg-cream py-5">
  <div class="container">
    <div id="checkoutLoaded" style="display:none;">
      <div class="row g-5">
        <div class="col-lg-8">
          <div class="checkout-form-box">
            <h4 class="mb-4">Your Selection</h4>
            <div id="checkoutItemsList" class="mb-3"></div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="order-summary-box">
            <h4 class="mb-4">Complete Order</h4>
            <div class="summary-row"><span>Total Items</span><span id="coTotalItems">0</span></div>

            <div class="d-grid gap-3 mt-4">
              <button type="button" id="btnWhatsApp" class="btn-luxury btn-whatsapp"><i class="bi bi-whatsapp fs-5"></i> Send Order via WhatsApp</button>
              <button type="button" id="btnTelegram" class="btn-luxury btn-telegram"><i class="bi bi-telegram fs-5"></i> Send Order via Telegram</button>
            </div>
            <p class="text-muted small mt-3 mb-0"><i class="bi bi-shield-lock"></i> No online payment required. Your order is confirmed directly with our team.</p>
          </div>
        </div>
      </div>
    </div>

    <div id="checkoutEmpty" class="empty-state" style="display:none;">
      <div class="empty-state-icon"><i class="bi bi-bag-x"></i></div>
      <h3>Your cart is empty</h3>
      <p class="text-muted">Add some products before proceeding to checkout.</p>
      <a href="<?= SITE_URL ?>/shop.php" class="btn-luxury btn-luxury-primary mt-3">Start Shopping <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

<?php
$extraScripts = <<<SCRIPT
<script>
document.addEventListener("DOMContentLoaded", function() {
  const cart = getCart();
  const loadedBox = document.getElementById("checkoutLoaded");
  const emptyBox = document.getElementById("checkoutEmpty");

  if (cart.length === 0) {
    loadedBox.style.display = "none";
    emptyBox.style.display = "block";
    return;
  }
  loadedBox.style.display = "block";
  emptyBox.style.display = "none";

  document.getElementById("checkoutItemsList").innerHTML = cart.map(item => {
    const variantText = item.variant_name ? ' (' + item.variant_name + ')' : '';
    return '<div class="d-flex justify-content-between small mb-2">' +
      '<span>' + item.name + variantText + ' <span class="text-muted">x' + item.qty + '</span></span>' +
      '</div>';
  }).join("");
  document.getElementById("coTotalItems").textContent = cart.length;

  function buildOrderMessage() {
    let msg = "Hello Tdcoroots,\\n\\nI would like to place an order.\\n\\n";
    msg += "Order Details\\n\\n";
    cart.forEach((item, i) => {
      const variantText = item.variant_name ? ' (' + item.variant_name + ')' : '';
      msg += (i + 1) + ". " + item.name + variantText + "\\n";
      msg += "   Quantity: " + item.qty + "\\n\\n";
    });
    msg += "Total Items: " + cart.length + "\\n\\n";
    msg += "Thank you.";
    return msg;
  }

  function submitOrder(channel) {
    const btn = channel === "whatsapp" ? document.getElementById("btnWhatsApp") : document.getElementById("btnTelegram");
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';

    const message = buildOrderMessage();
    const encoded = encodeURIComponent(message);
    let url;
    if (channel === "whatsapp") {
      url = "https://api.whatsapp.com/send?phone=" + SITE_WHATSAPP + "&text=" + encoded;
    } else {
      url = "https://t.me/" + SITE_TELEGRAM + "?text=" + encoded;
    }
    
    clearCart();
    btn.disabled = false;
    btn.innerHTML = originalHtml;
    window.open(url, "_blank");
    setTimeout(() => { window.location.href = SITE_URL + "/index.php"; }, 600);
  }

  document.getElementById("btnWhatsApp").addEventListener("click", () => submitOrder("whatsapp"));
  document.getElementById("btnTelegram").addEventListener("click", () => submitOrder("telegram"));
});
</script>
SCRIPT;
require_once __DIR__ . '/includes/footer.php';
?>
