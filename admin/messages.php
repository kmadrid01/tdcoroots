<?php
$adminActive = 'messages';
$adminPageTitle = 'Contact Messages';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();

if (isset($_GET['read'])) {
    $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?")->execute([(int)$_GET['read']]);
    redirect(SITE_URL . '/admin/messages.php');
}
if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM contact_messages WHERE id = ?")->execute([(int)$_GET['delete']]);
    redirect(SITE_URL . '/admin/messages.php');
}

$messages = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
?>

<div class="adm-card">
  <div class="table-responsive">
    <table class="adm-table">
      <thead><tr><th></th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($messages)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No messages yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($messages as $m): ?>
        <tr style="<?= $m['is_read'] ? '' : 'background:#F0F5EB;' ?>">
          <td><?= $m['is_read'] ? '' : '<span class="badge bg-danger" style="width:8px;height:8px;padding:0;border-radius:50%;"></span>' ?></td>
          <td class="fw-semibold"><?= h($m['name']) ?></td>
          <td><?= h($m['email']) ?></td>
          <td><?= h($m['subject']) ?></td>
          <td style="max-width:260px;" class="text-truncate"><?= h($m['message']) ?></td>
          <td><?= date('M j, Y', strtotime($m['created_at'])) ?></td>
          <td>
            <div class="d-flex gap-2">
              <?php if (!$m['is_read']): ?><a href="?read=<?= $m['id'] ?>" class="adm-btn adm-btn-outline adm-btn-icon"><i class="bi bi-check2"></i></a><?php endif; ?>
              <a href="?delete=<?= $m['id'] ?>" class="adm-btn adm-btn-danger adm-btn-icon" onclick="return confirm('Delete this message?');"><i class="bi bi-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
