<?php
$adminActive = 'dashboard';
$adminPageTitle = 'Dashboard';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();
$totalProducts = (int)$db->query("SELECT COUNT(*) FROM products WHERE deleted_at IS NULL")->fetchColumn();
$totalOrders = (int)$db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = (int)$db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$revenue = (float)$db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();
$totalCustomers = (int)$db->query("SELECT COUNT(*) FROM customers")->fetchColumn();

$bestSelling = $db->query("SELECT id, name, sold_count, price FROM products WHERE deleted_at IS NULL ORDER BY sold_count DESC LIMIT 5")->fetchAll();
$recentOrders = $db->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 8")->fetchAll();

$stats = [
    ['label' => 'Total Products', 'value' => $totalProducts, 'icon' => 'bi-box-seam', 'color' => '#146B4C'],
    ['label' => 'Total Orders', 'value' => $totalOrders, 'icon' => 'bi-receipt', 'color' => '#C0973E'],
    ['label' => 'Pending Orders', 'value' => $pendingOrders, 'icon' => 'bi-hourglass-split', 'color' => '#B4650A'],
    ['label' => 'Revenue Estimate', 'value' => money($revenue), 'icon' => 'bi-graph-up-arrow', 'color' => '#2E7D32'],
];
?>

<div class="row g-4 mb-4">
  <?php foreach ($stats as $s): ?>
  <div class="col-6 col-lg-3">
    <div class="adm-card adm-stat-card">
      <div class="adm-stat-icon" style="background: <?= $s['color'] ?>;"><i class="bi <?= $s['icon'] ?>"></i></div>
      <div>
        <p class="adm-stat-value"><?= is_numeric($s['value']) ? $s['value'] : h($s['value']) ?></p>
        <p class="adm-stat-label"><?= $s['label'] ?></p>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="adm-card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Recent Orders</h5>
        <a href="<?= SITE_URL ?>/admin/orders.php" class="adm-btn adm-btn-outline">View All</a>
      </div>
      <div class="table-responsive">
        <table class="adm-table">
          <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
          <tbody>
            <?php if (empty($recentOrders)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No orders yet</td></tr>
            <?php endif; ?>
            <?php foreach ($recentOrders as $o): ?>
            <tr>
              <td><a href="<?= SITE_URL ?>/admin/order-detail.php?id=<?= $o['id'] ?>" class="fw-semibold text-dark"><?= h($o['order_number']) ?></a></td>
              <td><?= h($o['full_name']) ?></td>
              <td><?= money($o['total']) ?></td>
              <td><span class="adm-badge adm-badge-<?= $o['status'] ?>"><?= h($o['status']) ?></span></td>
              <td><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="adm-card mb-4">
      <h5 class="mb-3">Best Selling Products</h5>
      <?php foreach ($bestSelling as $p): ?>
      <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
        <div>
          <div class="fw-semibold small"><?= h($p['name']) ?></div>
          <div class="text-muted" style="font-size:0.75rem;"><?= (int)$p['sold_count'] ?> sold</div>
        </div>
        <span class="fw-semibold small"><?= money($p['price']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="adm-card">
      <h5 class="mb-3">Quick Stats</h5>
      <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Total Customers</span><strong><?= $totalCustomers ?></strong></div>
      <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Avg. Order Value</span><strong><?= money($totalOrders ? $revenue / max(1,$totalOrders) : 0) ?></strong></div>
      <div class="d-flex justify-content-between py-2"><span class="text-muted small">Delivery Fee</span><strong><?= money(DELIVERY_FEE) ?></strong></div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
