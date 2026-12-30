/**
 * Tdcoroots — Cart Engine (localStorage based)
 */
const CART_KEY = 'tdcoroots_cart';

function getCart() {
  try {
    return JSON.parse(localStorage.getItem(CART_KEY)) || [];
  } catch (e) {
    return [];
  }
}

function saveCart(cart) {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
  updateCartBadge();
}

function addToCart(product, qty = 1) {
  const cart = getCart();
  // Use variant_id + product_id as unique key for variants
  const cartKey = product.variant_id ? `${product.id}_${product.variant_id}` : `${product.id}`;
  const existing = cart.find(item => item.cart_key === cartKey);
  if (existing) {
    existing.qty += qty;
  } else {
    cart.push({
      cart_key: cartKey,
      id: product.id,
      name: product.name,
      slug: product.slug,
      price: parseFloat(product.price),
      image: product.image,
      qty: qty,
      variant_id: product.variant_id || null,
      variant_name: product.variant_name || null
    });
  }
  saveCart(cart);
  showToast(`${product.name}${product.variant_name ? ' (' + product.variant_name + ')' : ''} added to cart`);
}

function removeFromCart(cartKey) {
  let cart = getCart();
  cart = cart.filter(item => item.cart_key != cartKey);
  saveCart(cart);
  if (typeof renderCartPage === 'function') renderCartPage();
}

function updateCartQty(cartKey, qty) {
  const cart = getCart();
  const item = cart.find(item => item.cart_key == cartKey);
  if (item) {
    item.qty = Math.max(1, parseInt(qty) || 1);
  }
  saveCart(cart);
  if (typeof renderCartPage === 'function') renderCartPage();
}

function clearCart() {
  localStorage.removeItem(CART_KEY);
  updateCartBadge();
}

function getCartCount() {
  return getCart().reduce((sum, item) => sum + item.qty, 0);
}

function getCartSubtotal() {
  return getCart().reduce((sum, item) => sum + (item.price * item.qty), 0);
}

function getCartTotal() {
  const subtotal = getCartSubtotal();
  const delivery = getCart().length > 0 ? (typeof DELIVERY_FEE !== 'undefined' ? DELIVERY_FEE : 30) : 0;
  return subtotal + delivery;
}

function updateCartBadge() {
  const badge = document.getElementById('cartBadge');
  if (!badge) return;
  const count = getCartCount();
  badge.textContent = count;
  badge.style.display = count > 0 ? 'flex' : 'none';
}

function showToast(message) {
  const toast = document.getElementById('shawToast');
  const msgEl = document.getElementById('shawToastMsg');
  if (!toast) return;
  msgEl.textContent = message;
  toast.classList.add('show');
  clearTimeout(window._toastTimeout);
  window._toastTimeout = setTimeout(() => toast.classList.remove('show'), 3000);
}

document.addEventListener('DOMContentLoaded', updateCartBadge);
