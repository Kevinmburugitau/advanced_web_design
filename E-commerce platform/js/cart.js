// ─────────────────────────────────────────────────────────────
// cart.js — AJAX cart interactions
// Uses fetch() to talk to process_cart.php without page reloads
// ─────────────────────────────────────────────────────────────

const CART_URL = '/AWD/E-commerce%20db/process_cart.php';

// ── Toast notification (replaces alert()) ────────────────────
function showToast(message, type = 'success') {
  const toast = document.getElementById('toast');
  if (!toast) return;
  toast.textContent  = message;
  toast.className    = `toast toast-${type} show`;
  setTimeout(() => toast.classList.remove('show'), 3000);
}

// ── Update cart badge in nav ──────────────────────────────────
function updateBadge(count) {
  const badge = document.getElementById('cartBadge');
  if (badge) badge.textContent = count;
}

// ── Add to cart ───────────────────────────────────────────────
async function addToCart(productId, productName, quantity = 1) {
  try {
    const formData = new FormData();
    formData.append('action',     'add');
    formData.append('product_id', productId);
    formData.append('quantity',   quantity);

    const response = await fetch(CART_URL, { method: 'POST', body: formData });
    const data     = await response.json();

    if (data.success) {
      showToast(`✅ ${productName} added to cart!`);
      updateBadge(data.cart_count);
    } else {
      showToast(`❌ ${data.message}`, 'error');
    }
  } catch (err) {
    showToast('❌ Network error. Try again.', 'error');
  }
}

// ── Update quantity ───────────────────────────────────────────
async function updateCart(productId, newQty) {
  try {
    const formData = new FormData();
    formData.append('action',     'update');
    formData.append('product_id', productId);
    formData.append('quantity',   newQty);

    const response = await fetch(CART_URL, { method: 'POST', body: formData });
    const data     = await response.json();

    if (data.success) {
      updateBadge(data.cart_count);

      if (newQty <= 0) {
        // Remove the item row from the DOM
        const itemEl = document.getElementById(`item-${productId}`);
        if (itemEl) itemEl.remove();
      } else {
        // Update quantity display
        const qtyEl = document.getElementById(`qty-${productId}`);
        if (qtyEl) qtyEl.textContent = newQty;
      }

      // Update grand total display
      const totalEl = document.getElementById('grandTotal');
      const finalEl = document.getElementById('grandTotalFinal');
      if (totalEl) totalEl.textContent = `KSh ${data.new_total}`;
      if (finalEl) finalEl.textContent = `KSh ${data.new_total}`;

      // If cart is now empty, reload to show empty state
      if (data.cart_count == 0) location.reload();
    }
  } catch (err) {
    showToast('❌ Network error. Try again.', 'error');
  }
}

// ── Remove item ───────────────────────────────────────────────
async function removeFromCart(productId) {
  try {
    const formData = new FormData();
    formData.append('action',     'remove');
    formData.append('product_id', productId);

    const response = await fetch(CART_URL, { method: 'POST', body: formData });
    const data     = await response.json();

    if (data.success) {
      const itemEl = document.getElementById(`item-${productId}`);
      if (itemEl) itemEl.remove();
      updateBadge(data.cart_count);
      showToast('Item removed from cart.');
      if (data.cart_count == 0) location.reload();
    }
  } catch (err) {
    showToast('❌ Network error. Try again.', 'error');
  }
}

// ── Attach "Add to Cart" buttons (products.php) ───────────────
document.querySelectorAll('.btn-add-cart').forEach(btn => {
  // Skip product.php — it has its own listener
  if (btn.id === 'addToCartBtn') return;

  btn.addEventListener('click', () => {
    const id   = btn.dataset.productId;
    const name = btn.dataset.productName;
    addToCart(id, name, 1);
  });
});
