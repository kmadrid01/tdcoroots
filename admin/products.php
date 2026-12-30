<?php
$adminActive = 'products';
$adminPageTitle = 'Products';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();
$isTrash = ($_GET['view'] ?? '') === 'trash';
$search = clean_input($_GET['search'] ?? '');
$where = [$isTrash ? "p.deleted_at IS NOT NULL" : "p.deleted_at IS NULL"];
$params = [];
if ($search) {
    $where[] = "p.name LIKE ?";
    $params[] = '%' . $search . '%';
}
$whereSql = 'WHERE ' . implode(' AND ', $where);
$orderBy = $isTrash ? 'p.deleted_at DESC' : 'p.created_at DESC';
$stmt = $db->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id $whereSql ORDER BY $orderBy");
$stmt->execute($params);
$products = $stmt->fetchAll();

$trashCount = (int)$db->query("SELECT COUNT(*) FROM products WHERE deleted_at IS NOT NULL")->fetchColumn();

if (isset($_GET['deleted'])) echo '<script>window.__flash = "Product moved to trash.";</script>';
if (isset($_GET['restored'])) echo '<script>window.__flash = "Product restored successfully.";</script>';
if (isset($_GET['purged'])) echo '<script>window.__flash = "Product permanently deleted.";</script>';
if (isset($_GET['saved'])) echo '<script>window.__flash = "Product saved successfully.";</script>';
?>

<div class="adm-card mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <form method="get" class="d-flex gap-2">
      <?php if ($isTrash): ?><input type="hidden" name="view" value="trash"><?php endif; ?>
      <input type="text" name="search" class="adm-input" placeholder="Search products..." value="<?= h($search) ?>" style="min-width:260px;">
      <button type="submit" class="adm-btn adm-btn-outline"><i class="bi bi-search"></i></button>
    </form>
    <div class="d-flex gap-2">
      <?php if ($isTrash): ?>
      <a href="<?= SITE_URL ?>/admin/products.php" class="adm-btn adm-btn-outline"><i class="bi bi-arrow-left"></i> Back to Products</a>
      <?php else: ?>
      <a href="<?= SITE_URL ?>/admin/products.php?view=trash" class="adm-btn adm-btn-outline"><i class="bi bi-trash"></i> Trash<?= $trashCount ? " ($trashCount)" : '' ?></a>
      <a href="<?= SITE_URL ?>/admin/product-form.php" class="adm-btn adm-btn-primary"><i class="bi bi-plus-lg"></i> Add Product</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="adm-card">
  <div class="table-responsive">
    <table class="adm-table">
      <thead>
        <?php if ($isTrash): ?>
        <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Deleted</th><th>Actions</th></tr>
        <?php else: ?>
        <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Featured</th><th>Best Seller</th><th>Actions</th></tr>
        <?php endif; ?>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
        <tr><td colspan="<?= $isTrash ? 6 : 9 ?>" class="text-center text-muted py-4"><?= $isTrash ? 'Trash is empty.' : 'No products found.' ?></td></tr>
        <?php endif; ?>
        <?php foreach ($products as $p):
          $imgPath = get_product_primary_image($p['id']);
          $img = resolve_image($imgPath, $p['name'], $p['id']);
        ?>
        <tr>
          <td><img src="<?= h($img) ?>" class="adm-thumb" title="<?= h($imgPath ?? 'NULL') ?>"></td>
          <td class="fw-semibold"><?= h($p['name']) ?></td>
          <?php if (isset($_GET['debug_images']) && $_GET['debug_images'] == '1'): ?>
            <td class="text-muted small"><?= h($imgPath ?? 'NULL') ?></td>
          <?php endif; ?>
          <td><?= h($p['category_name'] ?? '—') ?></td>
          <td><?= money($p['price']) ?></td>
          <?php if ($isTrash): ?>
          <td><?= $p['deleted_at'] ? date('M j, Y', strtotime($p['deleted_at'])) : '—' ?></td>
          <td>
            <div class="d-flex gap-2">
              <a href="<?= SITE_URL ?>/admin/product-restore.php?id=<?= $p['id'] ?>" class="adm-btn adm-btn-outline adm-btn-icon" title="Restore"><i class="bi bi-arrow-counterclockwise"></i></a>
              <button class="adm-btn adm-btn-danger adm-btn-icon" title="Delete Forever" onclick="confirmPurgeProduct(<?= $p['id'] ?>)"><i class="bi bi-x-lg"></i></button>
            </div>
          </td>
          <?php else: ?>
          <td><?= (int)$p['stock'] ?></td>
          <td><span class="adm-badge adm-badge-<?= $p['status'] ?>"><?= h($p['status']) ?></span></td>
          <td><?= $p['is_featured'] ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-dash-circle text-muted"></i>' ?></td>
          <td><?= $p['is_bestseller'] ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-dash-circle text-muted"></i>' ?></td>
          <td>
            <div class="d-flex gap-2">
              <a href="<?= SITE_URL ?>/admin/product-form.php?id=<?= $p['id'] ?>" class="adm-btn adm-btn-outline adm-btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
              <button class="adm-btn adm-btn-danger adm-btn-icon" title="Delete" onclick="confirmDeleteProduct(<?= $p['id'] ?>)"><i class="bi bi-trash"></i></button>
            </div>
          </td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
$adminExtraScripts = '<script>
if (window.__flash) { setTimeout(() => alert(window.__flash), 100); }
function confirmDeleteProduct(id) {
  if (confirm("Move this product to trash? You can restore it later.")) {
    window.location.href = `' . SITE_URL . '/admin/product-delete.php?id=${id}`;
  }
}
function confirmPurgeProduct(id) {
  if (confirm("Permanently delete this product? Its images will be removed and this action cannot be undone.")) {
    window.location.href = `' . SITE_URL . '/admin/product-delete.php?permanent=1&id=${id}`;
  }
}
</script>';
require_once __DIR__ . '/includes/admin-footer.php';
?>
