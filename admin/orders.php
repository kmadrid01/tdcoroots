<?php
$adminActive = 'orders';
$adminPageTitle = 'Orders';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();
$statusFilter = clean_input($_GET['status'] ?? '');
$search = clean_input($_GET['search'] ?? '');

$where = [];
$params = [];
if ($statusFilter) { $where[] = "status = ?"; $params[] = $statusFilter; }
if ($search) { $where[] = "(full_name LIKE ? OR order_number LIKE ? OR email LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $db->prepare("SELECT * FROM orders $whereSql ORDER BY created_at DESC");
$stmt->execute($params);
$orders = $stmt->fetchAll();

$statuses = ['pending','confirmed','processing','shipped','delivered','cancelled'];
?>

<div class="adm-card mb-4">
  <div class="d-flex flex-wrap justify-content-between gap-3">
    <form method="get" class="d-flex flex-wrap gap-2">
      <input type="text" name="search" class="adm-input" placeholder="Search order # / customer..." value="<?= h($search) ?>" style="min-width:240px;">
      <select name="status" class="adm-select" onchange="this.form.submit()" style="width:auto;">
        <option value="">All Statuses</option>
        <?php foreach ($statuses as $s): ?>
        <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="adm-btn adm-btn-outline"><i class="bi bi-search"></i></button>
    </form>
  </div>
</div>

<div class="adm-card">
  <div class="table-responsive">
    <table class="adm-table">
      <thead><tr><th>Order #</th><th>Customer</th><th>Phone</th><th>Total</th><th>Channel</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($orders)): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">No orders found.</td></tr>
        <?php endif; ?>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td class="fw-semibold"><?= h($o['order_number']) ?></td>
          <td><?= h($o['full_name']) ?></td>
          <td><?= h($o['phone']) ?></td>
          <td><?= money($o['total']) ?></td>
          <td><i class="bi bi-<?= $o['channel'] === 'whatsapp' ? 'whatsapp' : 'telegram' ?>"></i> <?= ucfirst($o['channel']) ?></td>
          <td>
            <form method="post" action="<?= SITE_URL ?>/admin/order-status.php" class="d-inline">
              <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
              <input type="hidden" name="id" value="<?= $o['id'] ?>">
              <select name="status" class="adm-select adm-badge adm-badge-<?= $o['status'] ?>" style="border:none; padding:0.35rem 0.6rem; font-weight:600;" onchange="this.form.submit()">
                <?php foreach ($statuses as $s): ?>
                <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
          <td><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
          <td><a href="<?= SITE_URL ?>/admin/order-detail.php?id=<?= $o['id'] ?>" class="adm-btn adm-btn-outline adm-btn-icon"><i class="bi bi-eye"></i></a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
