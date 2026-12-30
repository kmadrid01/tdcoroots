<?php
$adminActive = 'categories';
$adminPageTitle = 'Categories';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    if ($action === 'create' || $action === 'update') {
        $name = clean_input($_POST['name'] ?? '');
        $description = clean_input($_POST['description'] ?? '');
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
        $slug = slugify($name);
        $imagePath = null;

        // Handle image upload
        if (!empty($_FILES['image']['name'])) {
            if (!is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0777, true);
            }
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            $tmpPath = $_FILES['image']['tmp_name'];
            $mimeType = mime_content_type($tmpPath);
            if (in_array($mimeType, $allowedTypes)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $safeExt = preg_replace('/[^a-zA-Z0-9]/', '', $ext) ?: 'jpg';
                $newFileName = 'cat-' . $slug . '-' . uniqid() . '.' . $safeExt;
                $destPath = UPLOAD_DIR . $newFileName;
                if (move_uploaded_file($tmpPath, $destPath)) {
                    $imagePath = $newFileName;
                }
            }
        }

        if ($action === 'create') {
            $stmt = $db->prepare("INSERT INTO categories (name, slug, description, status, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $description, $status, $imagePath]);
        } else {
            $id = (int)$_POST['id'];
            $stmt = $db->prepare("UPDATE categories SET name=?, slug=?, description=?, status=?, image=? WHERE id=?");
            $stmt->execute([$name, $slug, $description, $status, $imagePath, $id]);
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
    }
    redirect(SITE_URL . '/admin/categories.php');
}

$categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.deleted_at IS NULL) as product_count FROM categories c ORDER BY c.name ASC")->fetchAll();
?>

<div class="d-flex justify-content-end mb-4">
  <button class="adm-btn adm-btn-primary" data-bs-toggle="modal" data-bs-target="#catModal" onclick="openCatModal()"><i class="bi bi-plus-lg"></i> Add Category</button>
</div>

<div class="adm-card">
  <div class="table-responsive">
    <table class="adm-table">
      <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($categories)): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">No categories yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($categories as $cat): ?>
        <tr>
          <td class="fw-semibold"><?= h($cat['name']) ?></td>
          <td class="text-muted"><?= h($cat['slug']) ?></td>
          <td><?= (int)$cat['product_count'] ?></td>
          <td><span class="adm-badge adm-badge-<?= $cat['status'] ?>"><?= h($cat['status']) ?></span></td>
          <td>
            <div class="d-flex gap-2">
              <button class="adm-btn adm-btn-outline adm-btn-icon" onclick='openCatModal(<?= json_encode($cat) ?>)'><i class="bi bi-pencil"></i></button>
              <form method="post" onsubmit="return confirm(\"Delete this category?\");" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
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

<!-- Modal -->
<div class="modal fade" id="catModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 20px;">
      <form method="post" id="catForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="catModalTitle">Add Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" id="catAction" value="create">
          <input type="hidden" name="id" id="catId">
          <div class="mb-3">
            <label class="adm-form-label">Category Name *</label>
            <input type="text" name="name" id="catName" class="adm-input" required>
          </div>
          <div class="mb-3">
            <label class="adm-form-label">Description</label>
            <textarea name="description" id="catDescription" class="adm-textarea" rows="3"></textarea>
          </div>
          <div class="mb-3">
            <label class="adm-form-label">Category Image</label>
            <input type="file" name="image" id="catImage" class="adm-input" accept="image/*">
            <div id="catImagePreview" class="mt-2"></div>
          </div>
          <div class="mb-0">
            <label class="adm-form-label">Status</label>
            <select name="status" id="catStatus" class="adm-select">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="adm-btn adm-btn-outline" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="adm-btn adm-btn-primary">Save Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$adminExtraScripts = '<script>
function openCatModal(cat) {
  const title = document.getElementById("catModalTitle");
  const action = document.getElementById("catAction");
  const id = document.getElementById("catId");
  const name = document.getElementById("catName");
  const description = document.getElementById("catDescription");
  const status = document.getElementById("catStatus");
  const imageInput = document.getElementById("catImage");
  const imagePreview = document.getElementById("catImagePreview");
  
  imageInput.value = "";
  imagePreview.innerHTML = "";
  
  if (cat) {
    title.textContent = "Edit Category";
    action.value = "update";
    id.value = cat.id;
    name.value = cat.name;
    description.value = cat.description || "";
    status.value = cat.status;
    if (cat.image) {
      imagePreview.innerHTML = `<img src="<?= UPLOAD_URL ?>${cat.image}" style="max-height:100px;border-radius:8px;">`;
    }
  } else {
    title.textContent = "Add Category";
    action.value = "create";
    id.value = "";
    name.value = "";
    description.value = "";
    status.value = "active";
  }
  new bootstrap.Modal(document.getElementById("catModal")).show();
}

document.getElementById("catImage").addEventListener("change", function(e) {
  const preview = document.getElementById("catImagePreview");
  if (e.target.files && e.target.files[0]) {
    const reader = new FileReader();
    reader.onload = function(ev) {
      preview.innerHTML = `<img src="${ev.target.result}" style="max-height:100px;border-radius:8px;">`;
    };
    reader.readAsDataURL(e.target.files[0]);
  }
});
</script>';
require_once __DIR__ . '/includes/admin-footer.php';
?>
