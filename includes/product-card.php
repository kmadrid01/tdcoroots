<?php
/**
 * Reusable Product Card partial.
 * Expects $p (product row array) to be set by the including page.
 */
$img = resolve_image($p['primary_image'] ?? null, $p['name'], $p['id']);

// Check if product has variants
$db = getDB();
$stmt = $db->prepare("SELECT price FROM product_variants WHERE product_id = ? AND status = 'active'");
$stmt->execute([$p['id']]);
$variants = $stmt->fetchAll();
$hasVariants = count($variants) > 0;
?>
<div class="product-card" data-product-id="<?= (int)$p['id'] ?>">
  <a href="<?= SITE_URL ?>/product.php?slug=<?= h($p['slug']) ?>" class="product-card-img-wrap d-block">
    <?php if (!empty($p['is_bestseller'])): ?>
      <span class="product-badge bestseller">Best Seller</span>
    <?php elseif (!empty($p['compare_price']) && $p['compare_price'] > $p['price']): ?>
      <span class="product-badge sale">Sale</span>
    <?php elseif (strtotime($p['created_at']) > strtotime('-21 days')): ?>
      <span class="product-badge new">New</span>
    <?php endif; ?>
    <img src="<?= h($img) ?>" alt="<?= h($p['name']) ?>" loading="lazy">
    <div class="product-quick-actions">
      <button type="button" class="btn-sm-round quick-add-btn"
        data-id="<?= (int)$p['id'] ?>" data-name="<?= h($p['name']) ?>" data-slug="<?= h($p['slug']) ?>"
        data-price="<?= h($p['price']) ?>" data-image="<?= h($img) ?>" title="Add to Cart">
        <i class="bi bi-bag-plus"></i>
      </button>
    </div>
  </a>
  <div class="product-card-body">
    <div class="product-card-cat"><?= h($p['category_name'] ?? 'Wellness') ?></div>
    <h3 class="product-card-title"><a href="<?= SITE_URL ?>/product.php?slug=<?= h($p['slug']) ?>" class="text-dark"><?= h($p['name']) ?></a></h3>
    <div class="d-flex justify-content-between align-items-center">
      <div class="rating-stars"><i class="bi bi-star-fill"></i> <span class="text-dark small">4.9</span></div>
    </div>
  </div>
</div>
