<?php
$adminActive = 'customers';
$adminPageTitle = 'Customers';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();
$search = clean_input($_GET['search'] ?? '');
$where = '';
$params = [];
if ($search) { $where = "WHERE full_name LIKE ? OR email LIKE ? OR phone LIKE ?"; $params = ["%$search%","%$search%","%$search%"]; }

$stmt = $db->prepare("SELECT c.*, (SELECT COUNT(*) FROM orders o WHERE o.customer_id = c.id) as order_count, (SELECT COALESCE(SUM(total),0) FROM orders o WHERE o.customer_id = c.id) as total_spent FROM customers c $where ORDER BY c.created_at DESC");
$stmt->execute($params);
$customers = $stmt->fetchAll();
?>

<div class="adm-card mb-4">
  <form method="get" class="d-flex gap-2">
    <input type="text" name="search" class="adm-input" placeholder="Search by name, email, or phone..." value="<?= h($search) ?>" style="min-width:280px;">
    <button type="submit" class="adm-btn adm-btn-outline"><i class="bi bi-search"></i></button>
  </form>
</div>

<div class="adm-card">
  <div class="table-responsive">
    <table class="adm-table">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Location</th><th>Orders</th><th>Total Spent</th><th>Joined</th></tr></thead>
      <tbody>
        <?php if (empty($customers)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No customers yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($customers as $c): ?>
        <tr>
          <td class="fw-semibold"><?= h($c['full_name']) ?></td>
          <td><?= h($c['email']) ?></td>
          <td><?= h($c['phone']) ?></td>
          <td><?= h(trim(($c['city'] ?? '') . ', ' . ($c['country'] ?? ''), ', ')) ?></td>
          <td><?= (int)$c['order_count'] ?></td>
          <td><?= money($c['total_spent']) ?></td>
          <td><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
