<?php
$pageTitle = "Your Cart — Tdcoroots";
$pageDescription = "Review your Tdcoroots cart, update quantities, and proceed to checkout.";
$pageRobots = 'noindex, follow';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container position-relative">
    <span class="eyebrow">Your Selection</span>
    <h1 class="section-title mt-2">Shopping Cart</h1>
  </div>
</section>

<section class="bg-cream py-5">
  <div class="container">
    <div id="cartLoaded" style="display:none;">
      <div class="row g-5">
        <div class="col-lg-8">
          <div id="cartItemsContainer"></div>
          <a href="<?= SITE_URL ?>/shop.php" class="btn-luxury btn-luxury-outline mt-4"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
        </div>
        <div class="col-lg-4">
          <div class="order-summary-box">
            <h4 class="mb-4">Order Summary</h4>
            <div class="summary-row"><span>Subtotal</span><span id="cartSubtotal">$0.00</span></div>
            <!-- <div class="summary-row"><span>Delivery Fee</span><span id="cartDelivery">$<?= number_format(DELIVERY_FEE, 2) ?></span></div>
            <div class="summary-row total"><span>Grand Total</span><span id="cartGrandTotal">$0.00</span></div> -->
            <a href="<?= SITE_URL ?>/checkout.php" class="btn-luxury btn-luxury-primary w-100 mt-4">Proceed to Checkout <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>

    <div id="cartEmpty" class="empty-state" style="display:none;">
      <div class="empty-state-icon"><i class="bi bi-bag-x"></i></div>
      <h3>Your cart is empty</h3>
      <p class="text-muted">Looks like you haven't added anything yet. Explore our collection to find your next favorite.</p>
      <a href="<?= SITE_URL ?>/shop.php" class="btn-luxury btn-luxury-primary mt-3">Start Shopping <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

<?php
$extraScripts = <<<SCRIPT
<script>
function renderCartPage() {
  const cart = getCart();
  const container = document.getElementById("cartItemsContainer");
  const loadedBox = document.getElementById("cartLoaded");
  const emptyBox = document.getElementById("cartEmpty");

  if (cart.length === 0) {
    loadedBox.style.display = "none";
    emptyBox.style.display = "block";
    return;
  }
  loadedBox.style.display = "block";
  emptyBox.style.display = "none";

  container.innerHTML = cart.map(item => {
    const variantHtml = item.variant_name ? '<div class="text-muted small mb-1">' + item.variant_name + '</div>' : '';
    return '<div class="cart-item-row" data-key="' + item.cart_key + '">' +
      '<div class="cart-item-img"><img src="' + item.image + '" alt="' + item.name + '"></div>' +
      '<div class="flex-grow-1">' +
      '<h5 class="mb-1"><a href="' + SITE_URL + '/product.php?slug=' + item.slug + '" class="text-dark">' + item.name + '</a></h5>' +
      variantHtml +
      '<div class="qty-selector">' +
      '<button type="button" onclick="updateCartQty(\'' + item.cart_key + '\', ' + (item.qty - 1) + ')">-</button>' +
      '<input type="number" value="' + item.qty + '" min="1" onchange="updateCartQty(\'' + item.cart_key + '\', this.value)">' +
      '<button type="button" onclick="updateCartQty(\'' + item.cart_key + '\', ' + (item.qty + 1) + ')">+</button>' +
      '</div>' +
      '</div>' +
      '<div class="text-end">' +
      '<button type="button" class="btn btn-link text-danger p-0 small" onclick="removeFromCart(\'' + item.cart_key + '\')"><i class="bi bi-trash"></i> Remove</button>' +
      '</div>' +
      '</div>';
  }).join("");

  document.getElementById("cartSubtotal").textContent = cart.length + " item(s)";
  document.getElementById("cartGrandTotal").textContent = "";
}
document.addEventListener("DOMContentLoaded", renderCartPage);
</script>
SCRIPT;
require_once __DIR__ . '/includes/footer.php';
?>
