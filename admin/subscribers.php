<?php
$adminActive = 'subscribers';
$adminPageTitle = 'Newsletter Subscribers';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();
if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM newsletter_subscribers WHERE id = ?")->execute([(int)$_GET['delete']]);
    redirect(SITE_URL . '/admin/subscribers.php');
}
$subscribers = $db->query("SELECT * FROM newsletter_subscribers ORDER BY created_at DESC")->fetchAll();
?>

<div class="adm-card">
  <div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">Total Subscribers: <?= count($subscribers) ?></h5>
  </div>
  <div class="table-responsive">
    <table class="adm-table">
      <thead><tr><th>Email</th><th>Subscribed On</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($subscribers)): ?>
        <tr><td colspan="3" class="text-center text-muted py-4">No subscribers yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($subscribers as $s): ?>
        <tr>
          <td class="fw-semibold"><?= h($s['email']) ?></td>
          <td><?= date('M j, Y', strtotime($s['created_at'])) ?></td>
          <td><a href="?delete=<?= $s['id'] ?>" class="adm-btn adm-btn-danger adm-btn-icon" onclick="return confirm('Remove this subscriber?');"><i class="bi bi-trash"></i></a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
