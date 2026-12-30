<?php
$adminActive = 'orders';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) redirect(SITE_URL . '/admin/orders.php');

$adminPageTitle = 'Order ' . $order['order_number'];

$itemsStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$statuses = ['pending','confirmed','processing','shipped','delivered','cancelled'];
?>

<div class="mb-4">
  <a href="<?= SITE_URL ?>/admin/orders.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Back to Orders</a>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="adm-card mb-4">
      <h5 class="mb-3">Order Items</h5>
      <div class="table-responsive">
        <table class="adm-table">
          <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
          <tbody>
            <?php foreach ($items as $it): ?>
            <tr>
              <td><?= h($it['product_name']) ?></td>
              <td><?= money($it['price']) ?></td>
              <td><?= (int)$it['quantity'] ?></td>
              <td><?= money($it['subtotal']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="d-flex flex-column align-items-end gap-1 mt-3">
        <div class="d-flex justify-content-between" style="width:220px;"><span class="text-muted">Subtotal</span><strong><?= money($order['subtotal']) ?></strong></div>
        <div class="d-flex justify-content-between" style="width:220px;"><span class="text-muted">Delivery Fee</span><strong><?= money($order['delivery_fee']) ?></strong></div>
        <div class="d-flex justify-content-between fs-5" style="width:220px;"><span>Total</span><strong><?= money($order['total']) ?></strong></div>
      </div>
    </div>

    <?php if ($order['notes']): ?>
    <div class="adm-card">
      <h5 class="mb-2">Additional Notes</h5>
      <p class="text-muted mb-0"><?= nl2br(h($order['notes'])) ?></p>
    </div>
    <?php endif; ?>
  </div>

  <div class="col-lg-4">
    <div class="adm-card mb-4">
      <h5 class="mb-3">Customer Information</h5>
      <ul class="list-unstyled d-flex flex-column gap-2 small">
        <li><strong>Name:</strong> <?= h($order['full_name']) ?></li>
        <li><strong>Email:</strong> <?= h($order['email']) ?></li>
        <li><strong>Phone:</strong> <?= h($order['phone']) ?></li>
        <li><strong>Country:</strong> <?= h($order['country']) ?></li>
        <li><strong>State:</strong> <?= h($order['state']) ?></li>
        <li><strong>City:</strong> <?= h($order['city']) ?></li>
        <li><strong>Address:</strong> <?= h($order['address']) ?></li>
        <li><strong>ZIP Code:</strong> <?= h($order['zip_code']) ?></li>
      </ul>
    </div>

    <div class="adm-card">
      <h5 class="mb-3">Order Status</h5>
      <form method="post" action="<?= SITE_URL ?>/admin/order-status.php">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" value="<?= $order['id'] ?>">
        <select name="status" class="adm-select mb-3">
          <?php foreach ($statuses as $s): ?>
          <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="adm-btn adm-btn-primary w-100 justify-content-center">Update Status</button>
      </form>
      <hr>
      <div class="d-flex justify-content-between small text-muted"><span>Order Date</span><span><?= date('M j, Y g:i A', strtotime($order['created_at'])) ?></span></div>
      <div class="d-flex justify-content-between small text-muted mt-2"><span>Channel</span><span><?= ucfirst($order['channel']) ?></span></div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
