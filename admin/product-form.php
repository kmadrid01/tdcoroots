<?php
$adminActive = 'products';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$product = null;
$existingImages = [];

if ($id) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) redirect(SITE_URL . '/admin/products.php');
    $existingImages = get_product_images($id);
    
    $stmt = $db->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY sort_order ASC");
    $stmt->execute([$id]);
    $existingVariants = $stmt->fetchAll();
} else {
    $existingVariants = [];
}

$adminPageTitle = $product ? 'Edit Product' : 'Add Product';
$categories = get_categories(false);
?>

<form action="<?= SITE_URL ?>/admin/product-save.php" method="post" enctype="multipart/form-data" id="productForm">
  <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
  <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="adm-card mb-4">
        <h5 class="mb-3">Basic Information</h5>
        <div class="row g-3">
          <div class="col-12">
            <label class="adm-form-label">Product Name *</label>
            <input type="text" name="name" class="adm-input" required value="<?= h($product['name'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="adm-form-label">Category</label>
            <select name="category_id" class="adm-select">
              <option value="">— Select Category —</option>
              <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= (($product['category_id'] ?? null) == $cat['id']) ? 'selected' : '' ?>><?= h($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="adm-form-label">Availability</label>
            <select name="availability" class="adm-select">
              <?php foreach (['in_stock' => 'In Stock', 'out_of_stock' => 'Out of Stock', 'preorder' => 'Pre-order'] as $val => $label): ?>
              <option value="<?= $val ?>" <?= (($product['availability'] ?? 'in_stock') === $val) ? 'selected' : '' ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <label class="adm-form-label">Short Description</label>
            <textarea name="short_description" class="adm-textarea" rows="2"><?= h($product['short_description'] ?? '') ?></textarea>
          </div>
          <div class="col-12">
            <label class="adm-form-label">Full Description</label>
            <textarea name="description" class="adm-textarea" rows="5"><?= h($product['description'] ?? '') ?></textarea>
          </div>
          <div class="col-12">
            <label class="adm-form-label">Benefits (one per line)</label>
            <textarea name="benefits" class="adm-textarea" rows="4"><?= h($product['benefits'] ?? '') ?></textarea>
          </div>
          <div class="col-12">
            <label class="adm-form-label">Usage Instructions</label>
            <textarea name="usage_instructions" class="adm-textarea" rows="3"><?= h($product['usage_instructions'] ?? '') ?></textarea>
          </div>
          <div class="col-12">
            <label class="adm-form-label">Ingredients</label>
            <textarea name="ingredients" class="adm-textarea" rows="3"><?= h($product['ingredients'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <div class="adm-card">
        <h5 class="mb-3">Product Images</h5>
        <label class="adm-image-upload-box d-block" for="imageInput">
          <i class="bi bi-cloud-arrow-up fs-2 d-block mb-2"></i>
          <span>Click to upload images (multiple allowed)</span>
          <input type="file" id="imageInput" name="images[]" multiple accept="image/*" class="d-none">
        </label>
        <div class="adm-preview-grid" id="newPreviewGrid"></div>

        <?php if ($existingImages): ?>
        <hr class="my-3">
        <label class="adm-form-label">Existing Images (check to remove)</label>
        <div class="adm-preview-grid">
          <?php foreach ($existingImages as $img): ?>
          <div class="adm-preview-item">
            <img src="<?= h(resolve_image($img['image_path'], $product['name'], $img['id'])) ?>">
            <label class="adm-preview-remove" style="width:auto; height:auto; padding:2px 6px; border-radius:6px;">
              <input type="checkbox" name="remove_images[]" value="<?= $img['id'] ?>"> Remove
            </label>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="adm-card">
        <h5 class="mb-3">Product Variants (Weights/Prices)</h5>
        <div id="variantsContainer">
          <?php foreach ($existingVariants as $v): ?>
          <div class="variant-row mb-3 p-3 border rounded" data-variant-id="<?= $v['id'] ?>">
            <div class="row g-2">
              <div class="col-md-4">
                <label class="adm-form-label small">Variant Name</label>
                <input type="text" name="variants[<?= $v['id'] ?>][name]" class="adm-input" value="<?= h($v['name']) ?>" placeholder="e.g., Pound">
              </div>
              <div class="col-md-3">
                <label class="adm-form-label small">Price ($)</label>
                <input type="number" step="0.01" name="variants[<?= $v['id'] ?>][price]" class="adm-input" value="<?= h($v['price']) ?>">
              </div>
              <div class="col-md-2">
                <label class="adm-form-label small">Stock</label>
                <input type="number" name="variants[<?= $v['id'] ?>][stock]" class="adm-input" value="<?= h($v['stock']) ?>">
              </div>
              <div class="col-md-2">
                <label class="adm-form-label small">Sort Order</label>
                <input type="number" name="variants[<?= $v['id'] ?>][sort_order]" class="adm-input" value="<?= h($v['sort_order']) ?>">
              </div>
              <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="adm-btn adm-btn-danger btn-sm w-100" onclick="removeVariant(this)">Delete</button>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <button type="button" class="adm-btn adm-btn-outline mt-2" onclick="addVariantRow()"><i class="bi bi-plus-lg"></i> Add Variant</button>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="adm-card mb-4">
        <h5 class="mb-3">Pricing & Stock</h5>
        <div class="mb-3">
          <label class="adm-form-label">Price ($) *</label>
          <input type="number" step="0.01" name="price" class="adm-input" required value="<?= h($product['price'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="adm-form-label">Compare-at Price ($)</label>
          <input type="number" step="0.01" name="compare_price" class="adm-input" value="<?= h($product['compare_price'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="adm-form-label">Stock Quantity</label>
          <input type="number" name="stock" class="adm-input" value="<?= h($product['stock'] ?? 0) ?>">
        </div>
      </div>

      <div class="adm-card mb-4">
        <h5 class="mb-3">Organization</h5>
        <div class="form-check mb-2">
          <input type="checkbox" class="form-check-input" name="is_featured" id="isFeatured" <?= !empty($product['is_featured']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isFeatured">Featured Product</label>
        </div>
        <div class="form-check mb-2">
          <input type="checkbox" class="form-check-input" name="is_bestseller" id="isBestseller" <?= !empty($product['is_bestseller']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isBestseller">Best Seller</label>
        </div>
        <div class="mb-0">
          <label class="adm-form-label">Status</label>
          <select name="status" class="adm-select">
            <option value="active" <?= (($product['status'] ?? 'active') === 'active') ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= (($product['status'] ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
      </div>

      <button type="submit" class="adm-btn adm-btn-primary w-100 justify-content-center py-2"><i class="bi bi-check-lg"></i> <?= $product ? 'Update Product' : 'Create Product' ?></button>
      <a href="<?= SITE_URL ?>/admin/products.php" class="adm-btn adm-btn-outline w-100 justify-content-center py-2 mt-2">Cancel</a>
    </div>
  </div>
</form>

<?php
$variantCount = isset($existingVariants) && is_array($existingVariants) ? count($existingVariants) : 0;
$variantCounterStart = $variantCount + 1;
$adminExtraScripts = <<<SCRIPT
<script>
let variantCounter = {$variantCounterStart};

document.getElementById("imageInput").addEventListener("change", function(e) {
  const grid = document.getElementById("newPreviewGrid");
  grid.innerHTML = "";
  Array.from(e.target.files).forEach(file => {
    const reader = new FileReader();
    reader.onload = function(ev) {
      const div = document.createElement("div");
      div.className = "adm-preview-item";
      div.innerHTML = '<img src="' + ev.target.result + '">';
      grid.appendChild(div);
    };
    reader.readAsDataURL(file);
  });
});

function addVariantRow() {
  const container = document.getElementById("variantsContainer");
  const row = document.createElement("div");
  row.className = "variant-row mb-3 p-3 border rounded";
  row.innerHTML = '<div class="row g-2">' +
    '<div class="col-md-4">' +
    '<label class="adm-form-label small">Variant Name</label>' +
    '<input type="text" name="variants[new_' + variantCounter + '][name]" class="adm-input" placeholder="e.g., Pound">' +
    '</div>' +
    '<div class="col-md-3">' +
    '<label class="adm-form-label small">Price ($)</label>' +
    '<input type="number" step="0.01" name="variants[new_' + variantCounter + '][price]" class="adm-input">' +
    '</div>' +
    '<div class="col-md-2">' +
    '<label class="adm-form-label small">Stock</label>' +
    '<input type="number" name="variants[new_' + variantCounter + '][stock]" class="adm-input" value="0">' +
    '</div>' +
    '<div class="col-md-2">' +
    '<label class="adm-form-label small">Sort Order</label>' +
    '<input type="number" name="variants[new_' + variantCounter + '][sort_order]" class="adm-input" value="0">' +
    '</div>' +
    '<div class="col-md-1 d-flex align-items-end">' +
    '<button type="button" class="adm-btn adm-btn-danger btn-sm w-100" onclick="removeVariant(this)">Delete</button>' +
    '</div>' +
    '</div>';
  container.appendChild(row);
  variantCounter++;
}

function removeVariant(btn) {
  const row = btn.closest(".variant-row");
  const variantId = row.dataset.variantId;
  if (variantId) {
    const input = document.createElement("input");
    input.type = "hidden";
    input.name = "delete_variants[]";
    input.value = variantId;
    document.getElementById("productForm").appendChild(input);
  }
  row.remove();
}
</script>
SCRIPT;
require_once __DIR__ . '/includes/admin-footer.php';
?>
