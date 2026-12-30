<?php
$pageTitle = "Shop All Products — Tdcoroots | Premium Natural Wellness";
$pageDescription = "Browse Tdcoroots's full collection of natural mushroom extracts, herbal supplements, wellness teas, and skincare — filter by category, price, and more.";
$activePage = 'shop';
require_once __DIR__ . '/includes/header.php';

$categories = get_categories();
$search = clean_input($_GET['search'] ?? '');
$categoryFilter = clean_input($_GET['category'] ?? '');
$sort = clean_input($_GET['sort'] ?? 'newest');
$filter = clean_input($_GET['filter'] ?? '');
$minPrice = isset($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) ? (float)$_GET['max_price'] : null;
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;

$args = [
    'search' => $search,
    'category' => $categoryFilter,
    'sort' => $sort,
    'limit' => $perPage,
    'offset' => ($page - 1) * $perPage,
];
if (!is_null($minPrice)) $args['min_price'] = $minPrice;
if (!is_null($maxPrice)) $args['max_price'] = $maxPrice;
if ($filter === 'featured') $args['featured'] = true;
if ($filter === 'bestseller') $args['bestseller'] = true;

$products = get_products($args);
$totalProducts = count_products($args);
$totalPages = max(1, ceil($totalProducts / $perPage));

function shop_url($overrides = []) {
    $params = array_merge($_GET, $overrides);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return SITE_URL . '/shop.php?' . http_build_query($params);
}
?>

<section class="page-header">
  <div class="container position-relative">
    <span class="eyebrow">Our Collection</span>
    <h1 class="section-title mt-2">Shop All Products</h1>
    <p class="section-subtitle mx-auto">Premium natural wellness, thoughtfully curated for your everyday ritual.</p>
  </div>
</section>

<section class="bg-cream py-5">
  <div class="container">
    <div class="row g-4">
      <!-- Filters Sidebar -->
      <div class="col-lg-3">
        <div class="filter-card mb-4">
          <div class="filter-title">Search</div>
          <form method="get" action="<?= SITE_URL ?>/shop.php">
            <div class="position-relative">
              <input type="text" name="search" class="form-control form-control-shaw" placeholder="Search products..." value="<?= h($search) ?>">
              <button type="submit" class="btn-sm-round position-absolute" style="right:4px; top:4px; border:none;"><i class="bi bi-search"></i></button>
            </div>
          </form>
        </div>

        <div class="filter-card mb-4">
          <div class="filter-title">Categories</div>
          <a href="<?= shop_url(['category' => null, 'page' => null]) ?>" class="filter-checkbox <?= !$categoryFilter ? 'fw-bold' : '' ?>" style="color: <?= !$categoryFilter ? 'var(--clr-clay-dark)' : 'inherit' ?>">
            <i class="bi bi-circle<?= !$categoryFilter ? '-fill' : '' ?>"></i> All Products
          </a>
          <?php foreach ($categories as $cat): ?>
          <a href="<?= shop_url(['category' => $cat['slug'], 'page' => null]) ?>" class="filter-checkbox d-block" style="color: <?= $categoryFilter === $cat['slug'] ? 'var(--clr-clay-dark)' : 'inherit' ?>; font-weight: <?= $categoryFilter === $cat['slug'] ? '600' : '400' ?>;">
            <i class="bi bi-circle<?= $categoryFilter === $cat['slug'] ? '-fill' : '' ?>"></i> <?= h($cat['name']) ?>
          </a>
          <?php endforeach; ?>
        </div>

        <!-- <div class="filter-card mb-4">
          <div class="filter-title">Price Range</div>
          <form method="get" action="<?= SITE_URL ?>/shop.php">
            <?php foreach (['search','category','sort','filter'] as $k): if (!empty($_GET[$k])): ?>
              <input type="hidden" name="<?= $k ?>" value="<?= h($_GET[$k]) ?>">
            <?php endif; endforeach; ?>
            <div class="d-flex gap-2 mb-3">
              <input type="number" name="min_price" placeholder="Min" class="form-control form-control-shaw" value="<?= h($minPrice) ?>">
              <input type="number" name="max_price" placeholder="Max" class="form-control form-control-shaw" value="<?= h($maxPrice) ?>">
            </div>
            <button type="submit" class="btn-luxury btn-luxury-outline w-100" style="padding: 0.6rem;">Apply</button>
          </form>
        </div> -->

        <div class="filter-card">
          <div class="filter-title">Quick Filters</div>
          <a href="<?= shop_url(['filter' => 'featured', 'page' => null]) ?>" class="filter-checkbox d-block"><i class="bi bi-star"></i> Featured</a>
          <a href="<?= shop_url(['filter' => 'bestseller', 'page' => null]) ?>" class="filter-checkbox d-block"><i class="bi bi-fire"></i> Best Sellers</a>
          <a href="<?= shop_url(['sort' => 'newest', 'page' => null]) ?>" class="filter-checkbox d-block"><i class="bi bi-clock-history"></i> Latest</a>
        </div>
      </div>

      <!-- Products -->
      <div class="col-lg-9">
        <div class="shop-toolbar d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
          <span class="text-muted small"><?= $totalProducts ?> product<?= $totalProducts !== 1 ? 's' : '' ?> found</span>
          <form method="get" action="<?= SITE_URL ?>/shop.php" class="d-flex align-items-center gap-2" id="sortForm">
            <?php foreach (['search','category','filter'] as $k): if (!empty($_GET[$k])): ?>
              <input type="hidden" name="<?= $k ?>" value="<?= h($_GET[$k]) ?>">
            <?php endif; endforeach; ?>
            <label class="text-muted small mb-0">Sort by:</label>
            <select name="sort" class="form-select form-select-shaw" onchange="this.form.submit()">
              <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
              <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
              <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
              <option value="alphabetical" <?= $sort === 'alphabetical' ? 'selected' : '' ?>>Alphabetical</option>
              <option value="bestselling" <?= $sort === 'bestselling' ? 'selected' : '' ?>>Best Selling</option>
            </select>
          </form>
        </div>

        <?php if (empty($products)): ?>
        <div class="empty-state">
          <div class="empty-state-icon"><i class="bi bi-emoji-frown"></i></div>
          <h3>No products found</h3>
          <p class="text-muted">Try adjusting your filters or search terms.</p>
          <a href="<?= SITE_URL ?>/shop.php" class="btn-luxury btn-luxury-primary mt-3">Clear Filters</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
          <?php foreach ($products as $i => $p): ?>
          <div class="col-6 col-lg-4 reveal" style="transition-delay: <?= ($i % 6) * 0.06 ?>s;">
            <?php include __DIR__ . '/includes/product-card.php'; ?>
          </div>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <nav class="d-flex justify-content-center mt-5">
          <ul class="pagination">
            <?php for ($pg = 1; $pg <= $totalPages; $pg++): ?>
            <li class="page-item <?= $pg === $page ? 'active' : '' ?>">
              <a class="page-link" href="<?= shop_url(['page' => $pg]) ?>" style="border-radius: 50%; margin: 0 4px; <?= $pg === $page ? 'background: var(--clr-charcoal); border-color: var(--clr-charcoal);' : 'color: var(--clr-charcoal);' ?>"><?= $pg ?></a>
            </li>
            <?php endfor; ?>
          </ul>
        </nav>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
