<?php
$adminActive = 'testimonials';
$adminPageTitle = 'Testimonials';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    if ($action === 'create' || $action === 'update') {
        $name = clean_input($_POST['customer_name'] ?? '');
        $location = clean_input($_POST['customer_location'] ?? '');
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $message = clean_input($_POST['message'] ?? '');
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
        if ($action === 'create') {
            $stmt = $db->prepare("INSERT INTO testimonials (customer_name, customer_location, rating, message, status) VALUES (?,?,?,?,?)");
            $stmt->execute([$name, $location, $rating, $message, $status]);
        } else {
            $id = (int)$_POST['id'];
            $stmt = $db->prepare("UPDATE testimonials SET customer_name=?, customer_location=?, rating=?, message=?, status=? WHERE id=?");
            $stmt->execute([$name, $location, $rating, $message, $status, $id]);
        }
    } elseif ($action === 'delete') {
        $stmt = $db->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([(int)$_POST['id']]);
    }
    redirect(SITE_URL . '/admin/testimonials.php');
}

$testimonials = $db->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-end mb-4">
  <button class="adm-btn adm-btn-primary" onclick="openTestModal()"><i class="bi bi-plus-lg"></i> Add Testimonial</button>
</div>

<div class="adm-card">
  <div class="table-responsive">
    <table class="adm-table">
      <thead><tr><th>Customer</th><th>Location</th><th>Rating</th><th>Message</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($testimonials)): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No testimonials yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($testimonials as $t): ?>
        <tr>
          <td class="fw-semibold"><?= h($t['customer_name']) ?></td>
          <td><?= h($t['customer_location']) ?></td>
          <td><?= str_repeat('★', $t['rating']) ?></td>
          <td style="max-width:280px;" class="text-truncate"><?= h($t['message']) ?></td>
          <td><span class="adm-badge adm-badge-<?= $t['status'] ?>"><?= h($t['status']) ?></span></td>
          <td>
            <div class="d-flex gap-2">
              <button class="adm-btn adm-btn-outline adm-btn-icon" onclick='openTestModal(<?= json_encode($t) ?>)'><i class="bi bi-pencil"></i></button>
              <form method="post" onsubmit="return confirm(\"Delete this testimonial?\");" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-danger adm-btn-icon"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="testModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:20px;">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="testModalTitle">Add Testimonial</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" id="testAction" value="create">
          <input type="hidden" name="id" id="testId">
          <div class="mb-3"><label class="adm-form-label">Customer Name *</label><input type="text" name="customer_name" id="testName" class="adm-input" required></div>
          <div class="mb-3"><label class="adm-form-label">Location</label><input type="text" name="customer_location" id="testLocation" class="adm-input"></div>
          <div class="mb-3"><label class="adm-form-label">Rating</label>
            <select name="rating" id="testRating" class="adm-select">
              <?php for ($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> Stars</option><?php endfor; ?>
            </select>
          </div>
          <div class="mb-3"><label class="adm-form-label">Message *</label><textarea name="message" id="testMessage" class="adm-textarea" rows="4" required></textarea></div>
          <div class="mb-0"><label class="adm-form-label">Status</label>
            <select name="status" id="testStatus" class="adm-select"><option value="active">Active</option><option value="inactive">Inactive</option></select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="adm-btn adm-btn-outline" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="adm-btn adm-btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$adminExtraScripts = '<script>
function openTestModal(t) {
  document.getElementById("testModalTitle").textContent = t ? "Edit Testimonial" : "Add Testimonial";
  document.getElementById("testAction").value = t ? "update" : "create";
  document.getElementById("testId").value = t ? t.id : "";
  document.getElementById("testName").value = t ? t.customer_name : "";
  document.getElementById("testLocation").value = t ? t.customer_location : "";
  document.getElementById("testRating").value = t ? t.rating : 5;
  document.getElementById("testMessage").value = t ? t.message : "";
  document.getElementById("testStatus").value = t ? t.status : "active";
  new bootstrap.Modal(document.getElementById("testModal")).show();
}
</script>';
require_once __DIR__ . '/includes/admin-footer.php';
?>
