<?php
require_once __DIR__ . '/includes/functions.php';

$slug = clean_input($_GET['slug'] ?? '');
$product = $slug ? get_product_by_slug($slug) : null;

if (!$product) {
    header('HTTP/1.1 404 Not Found');
    $pageTitle = "Product Not Found — Tdcoroots";
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="py-5"><div class="container empty-state"><div class="empty-state-icon"><i class="bi bi-search"></i></div><h2>Product Not Found</h2><p class="text-muted">The product you are looking for does not exist or is no longer available.</p><a href="' . SITE_URL . '/shop.php" class="btn-luxury btn-luxury-primary mt-3">Back to Shop</a></div></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Increment views
try {
    $db = getDB();
    $db->prepare("UPDATE products SET views = views + 1 WHERE id = ?")->execute([$product['id']]);
} catch (Exception $e) {}

$pageTitle = $product['name'] . " — Tdcoroots";
$pageDescription = $product['short_description'] ?: substr(strip_tags($product['description']), 0, 155);
require_once __DIR__ . '/includes/header.php';

$images = $product['images'];
if (empty($images)) {
    $images = [['image_path' => null, 'is_primary' => 1]];
}
$related = get_products(['category' => $product['category_slug'], 'exclude_id' => $product['id'], 'limit' => 4]);

$benefitsList = array_filter(array_map('trim', explode("\n", $product['benefits'] ?? '')));

// Fetch product variants
$variants = [];
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM product_variants WHERE product_id = ? AND status = 'active' ORDER BY sort_order ASC");
    $stmt->execute([$product['id']]);
    $variants = $stmt->fetchAll();
} catch (Exception $e) {}
?>

<nav class="mt-5 pt-5" aria-label="breadcrumb">
  <div class="container pt-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php" class="text-muted">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/shop.php" class="text-muted">Shop</a></li>
      <?php if ($product['category_name']): ?>
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/shop.php?category=<?= h($product['category_slug']) ?>" class="text-muted"><?= h($product['category_name']) ?></a></li>
      <?php endif; ?>
      <li class="breadcrumb-item active"><?= h($product['name']) ?></li>
    </ol>
  </div>
</nav>

<section class="pt-2 pb-5">
  <div class="container">
    <div class="row g-5">
      <!-- Gallery -->
      <div class="col-lg-6">
        <div class="pd-gallery-main mb-3" id="pdGalleryMain">
          <img src="<?= h(resolve_image($images[0]['image_path'], $product['name'], $product['id'])) ?>" alt="<?= h($product['name']) ?>" id="pdMainImage">
        </div>
        <?php if (count($images) > 1): ?>
        <div class="row g-2">
          <?php foreach ($images as $i => $img): ?>
          <div class="col-3">
            <div class="pd-thumb <?= $i === 0 ? 'active' : '' ?>" data-img="<?= h(resolve_image($img['image_path'], $product['name'], $product['id'] + $i)) ?>">
              <img src="<?= h(resolve_image($img['image_path'], $product['name'], $product['id'] + $i)) ?>" alt="<?= h($product['name']) ?> thumbnail">
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Details -->
      <div class="col-lg-6">
        <div class="product-card-cat mb-2"><?= h($product['category_name'] ?? 'Wellness') ?></div>
        <h1 class="section-title" style="font-size:2.2rem;"><?= h($product['name']) ?></h1>
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="rating-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
          <span class="text-muted small">(<?= 40 + $product['id'] * 7 ?> reviews)</span>
          <?php if ($product['availability'] === 'in_stock'): ?>
          <span class="badge" style="background: var(--clr-olive); border-radius: var(--radius-pill); padding: 0.4rem 0.9rem;">In Stock</span>
          <?php else: ?>
          <span class="badge" style="background: var(--clr-clay-dark); border-radius: var(--radius-pill); padding: 0.4rem 0.9rem;">Out of Stock</span>
          <?php endif; ?>
        </div>
        <div class="pd-price mb-3" id="pdPriceDisplay" style="display:none;">
          <?php if ($variants): ?>
            <?php 
              $prices = array_column($variants, 'price');
              $minPrice = min($prices);
              $maxPrice = max($prices);
              if ($minPrice == $maxPrice) {
                echo money($minPrice);
              } else {
                echo money($minPrice) . ' - ' . money($maxPrice);
              }
            ?>
          <?php else: ?>
            <?php if (!empty($product['compare_price']) && $product['compare_price'] > $product['price']): ?>
              <span class="old-price text-muted" style="font-size:1.2rem; text-decoration:line-through; margin-right:10px;"><?= money($product['compare_price']) ?></span>
            <?php endif; ?>
            <?= money($product['price']) ?>
          <?php endif; ?>
        </div>
        <p class="text-muted"><?= h($product['short_description']) ?></p>

        <?php if ($variants): ?>
        <div class="mb-4">
          <label class="form-label-shaw mb-2">Select Weights (multiple allowed)</label>
          <div class="variant-selector" id="variantSelector">
            <?php foreach ($variants as $v): ?>
            <div class="variant-item">
              <label class="variant-checkbox">
                <input type="checkbox" class="variant-check" 
                  data-variant-id="<?= $v['id'] ?>" 
                  data-variant-name="<?= h($v['name']) ?>" 
                  data-variant-price="<?= $v['price'] ?>"
                  data-variant-stock="<?= $v['stock'] ?>">
                <span><?= h($v['name']) ?></span>
              </label>
              <input type="number" class="variant-qty" value="1" min="1" disabled>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <div class="d-flex align-items-center gap-3 my-4">
          <?php if ($variants): ?>
          <button type="button" id="pdAddToCart" class="btn-luxury btn-luxury-primary flex-grow-1"
            data-id="<?= (int)$product['id'] ?>" data-name="<?= h($product['name']) ?>" data-slug="<?= h($product['slug']) ?>"
            data-price="<?= h($product['price']) ?>" data-image="<?= h(resolve_image($images[0]['image_path'], $product['name'], $product['id'])) ?>"
            <?= $product['availability'] !== 'in_stock' ? 'disabled' : '' ?>>
            <i class="bi bi-bag-plus"></i> Add Selected to Cart
          </button>
          <?php else: ?>
          <div class="qty-selector">
            <button type="button" id="pdQtyMinus">-</button>
            <input type="number" id="pdQty" value="1" min="1">
            <button type="button" id="pdQtyPlus">+</button>
          </div>
          <button type="button" id="pdAddToCart" class="btn-luxury btn-luxury-primary flex-grow-1"
            data-id="<?= (int)$product['id'] ?>" data-name="<?= h($product['name']) ?>" data-slug="<?= h($product['slug']) ?>"
            data-price="<?= h($product['price']) ?>" data-image="<?= h(resolve_image($images[0]['image_path'], $product['name'], $product['id'])) ?>"
            <?= $product['availability'] !== 'in_stock' ? 'disabled' : '' ?>>
            <i class="bi bi-bag-plus"></i> Add to Cart
          </button>
          <?php endif; ?>
        </div>
        <a href="<?= SITE_URL ?>/cart.php" class="btn-luxury btn-luxury-outline w-100 mb-4" id="pdBuyNow" style="display:none;">Go to Cart <i class="bi bi-arrow-right"></i></a>

        <div class="d-flex gap-4 py-3 border-top border-bottom mb-4" style="border-color: var(--clr-border) !important;">
          <div class="d-flex align-items-center gap-2 small text-muted"><i class="bi bi-shield-check"></i> Lab Tested</div>
          <div class="d-flex align-items-center gap-2 small text-muted"><i class="bi bi-truck"></i> Global Shipping</div>
          <div class="d-flex align-items-center gap-2 small text-muted"><i class="bi bi-arrow-repeat"></i> Easy Support</div>
        </div>

        <!-- Tabs -->
        <ul class="nav pd-tabs" role="tablist">
          <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-desc">Description</button></li>
          <?php if ($benefitsList): ?><li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-benefits">Benefits</button></li><?php endif; ?>
          <?php if ($product['usage_instructions']): ?><li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-usage">Usage</button></li><?php endif; ?>
          <?php if ($product['ingredients']): ?><li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-ingredients">Ingredients</button></li><?php endif; ?>
        </ul>
        <div class="tab-content pt-3">
          <div class="tab-pane fade show active" id="tab-desc"><p class="text-muted mb-0"><?= nl2br(h($product['description'])) ?></p></div>
          <?php if ($benefitsList): ?>
          <div class="tab-pane fade" id="tab-benefits">
            <ul class="list-unstyled">
              <?php foreach ($benefitsList as $b): ?>
              <li class="d-flex gap-2 mb-2"><i class="bi bi-check-circle-fill" style="color: var(--clr-olive);"></i> <span class="text-muted"><?= h($b) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>
          <?php if ($product['usage_instructions']): ?>
          <div class="tab-pane fade" id="tab-usage"><p class="text-muted mb-0"><?= nl2br(h($product['usage_instructions'])) ?></p></div>
          <?php endif; ?>
          <?php if ($product['ingredients']): ?>
          <div class="tab-pane fade" id="tab-ingredients"><p class="text-muted mb-0"><?= nl2br(h($product['ingredients'])) ?></p></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Reviews Placeholder -->
<section class="bg-cream-dark">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Feedback</span>
      <h2 class="section-title mt-2">Customer Reviews</h2>
    </div>
    <div class="row g-4">
      <?php
      $sampleReviews = [
        ['name' => 'Jessica R.', 'rating' => 5, 'text' => 'Excellent quality and fast shipping. Will definitely order again!'],
        ['name' => 'Marcus T.', 'rating' => 5, 'text' => 'I noticed a real difference within a couple weeks. Highly recommend.'],
        ['name' => 'Elena V.', 'rating' => 4, 'text' => 'Great product overall, packaging could be improved slightly.'],
      ];
      foreach ($sampleReviews as $r):
      ?>
      <div class="col-md-4 reveal">
        <div class="testimonial-card">
          <div class="rating-stars mb-2"><?php for ($s=0;$s<$r['rating'];$s++) echo '<i class="bi bi-star-fill"></i>'; ?></div>
          <p class="text-muted">&ldquo;<?= h($r['text']) ?>&rdquo;</p>
          <strong class="small"><?= h($r['name']) ?></strong>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Related Products -->
<?php if ($related): ?>
<section class="bg-cream">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">You May Also Like</span>
      <h2 class="section-title mt-2">Related Products</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($related as $i => $p): ?>
      <div class="col-6 col-lg-3 reveal" style="transition-delay: <?= $i * 0.08 ?>s;">
        <?php include __DIR__ . '/includes/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
$extraScripts = <<<SCRIPT
<script>
document.addEventListener("DOMContentLoaded", function() {
  const hasVariants = document.getElementById("variantSelector") !== null;
  
  // Variant selector - multi-select with checkboxes
  if (hasVariants) {
    const variantSelector = document.getElementById("variantSelector");
    const variantChecks = variantSelector.querySelectorAll(".variant-check");
    
    variantChecks.forEach(check => {
      check.addEventListener("change", function() {
        const item = this.closest(".variant-item");
        const qtyInput = item.querySelector(".variant-qty");
        
        if (this.checked) {
          item.classList.add("selected");
          qtyInput.disabled = false;
        } else {
          item.classList.remove("selected");
          qtyInput.disabled = true;
        }
      });
    });
  }

  // Quantity selector for products without variants
  if (!hasVariants) {
    const qtyInput = document.getElementById("pdQty");
    document.getElementById("pdQtyMinus").addEventListener("click", () => { qtyInput.value = Math.max(1, parseInt(qtyInput.value) - 1); });
    document.getElementById("pdQtyPlus").addEventListener("click", () => { qtyInput.value = parseInt(qtyInput.value) + 1; });
  }

  document.querySelectorAll(".pd-thumb").forEach(thumb => {
    thumb.addEventListener("click", function() {
      document.querySelectorAll(".pd-thumb").forEach(t => t.classList.remove("active"));
      this.classList.add("active");
      document.getElementById("pdMainImage").src = this.dataset.img;
    });
  });

  const mainImg = document.getElementById("pdGalleryMain");
  if (mainImg) {
    mainImg.addEventListener("mousemove", function(e) {
      const img = document.getElementById("pdMainImage");
      const rect = this.getBoundingClientRect();
      const x = ((e.clientX - rect.left) / rect.width) * 100;
      const y = ((e.clientY - rect.top) / rect.height) * 100;
      img.style.transformOrigin = x + "% " + y + "%";
      img.style.transform = "scale(1.8)";
    });
    mainImg.addEventListener("mouseleave", function() {
      document.getElementById("pdMainImage").style.transform = "scale(1)";
    });
  }

  const addBtn = document.getElementById("pdAddToCart");
  if (addBtn) {
    addBtn.addEventListener("click", function() {
      if (hasVariants) {
        // Product with variants - multi-select
        const variantChecks = document.querySelectorAll(".variant-check:checked");
        
        if (variantChecks.length === 0) {
          showToast("Please select at least one weight");
          return;
        }
        
        let addedCount = 0;
        variantChecks.forEach(check => {
          const item = check.closest(".variant-item");
          const qty = parseInt(item.querySelector(".variant-qty").value) || 1;
          
          const cartItem = {
            id: parseInt(this.dataset.id),
            name: this.dataset.name,
            slug: this.dataset.slug,
            price: check.dataset.variantPrice,
            image: this.dataset.image,
            variant_id: parseInt(check.dataset.variantId),
            variant_name: check.dataset.variantName
          };
          
          addToCart(cartItem, qty);
          addedCount++;
        });
        
        document.getElementById("pdBuyNow").style.display = "flex";
        showToast(addedCount + " item(s) added to cart");
      } else {
        // Product without variants - normal add to cart
        const qty = parseInt(document.getElementById("pdQty").value) || 1;
        addToCart({
          id: parseInt(this.dataset.id),
          name: this.dataset.name,
          slug: this.dataset.slug,
          price: this.dataset.price,
          image: this.dataset.image
        }, qty);
        document.getElementById("pdBuyNow").style.display = "flex";
      }
    });
  }
});
</script>
SCRIPT;
require_once __DIR__ . '/includes/footer.php';
?>
