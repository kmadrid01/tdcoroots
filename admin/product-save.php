<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
    redirect(SITE_URL . '/admin/products.php');
}

$db = getDB();
$id = isset($_POST['id']) ? (int)$_POST['id'] : null;

$name = clean_input($_POST['name'] ?? '');
$slug = slugify($name);
$categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
$shortDesc = clean_input($_POST['short_description'] ?? '');
$description = trim($_POST['description'] ?? '');
$benefits = trim($_POST['benefits'] ?? '');
$usage = trim($_POST['usage_instructions'] ?? '');
$ingredients = trim($_POST['ingredients'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$comparePrice = !empty($_POST['compare_price']) ? (float)$_POST['compare_price'] : null;
$stock = (int)($_POST['stock'] ?? 0);
$availability = in_array($_POST['availability'] ?? '', ['in_stock','out_of_stock','preorder']) ? $_POST['availability'] : 'in_stock';
$isFeatured = isset($_POST['is_featured']) ? 1 : 0;
$isBestseller = isset($_POST['is_bestseller']) ? 1 : 0;
$status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

if (!$name || $price <= 0) {
    redirect(SITE_URL . '/admin/product-form.php' . ($id ? '?id=' . $id : '') . '&error=1');
}

// Ensure unique slug
$baseSlug = $slug;
$suffix = 1;
while (true) {
    $stmt = $db->prepare("SELECT id FROM products WHERE slug = ? AND id != ?");
    $stmt->execute([$slug, $id ?: 0]);
    if (!$stmt->fetch()) break;
    $slug = $baseSlug . '-' . (++$suffix);
}

if ($id) {
    $stmt = $db->prepare("UPDATE products SET category_id=?, name=?, slug=?, short_description=?, description=?, benefits=?, usage_instructions=?, ingredients=?, price=?, compare_price=?, stock=?, availability=?, is_featured=?, is_bestseller=?, status=? WHERE id=?");
    $stmt->execute([$categoryId, $name, $slug, $shortDesc, $description, $benefits, $usage, $ingredients, $price, $comparePrice, $stock, $availability, $isFeatured, $isBestseller, $status, $id]);
    $productId = $id;
} else {
    $stmt = $db->prepare("INSERT INTO products (category_id, name, slug, short_description, description, benefits, usage_instructions, ingredients, price, compare_price, stock, availability, is_featured, is_bestseller, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$categoryId, $name, $slug, $shortDesc, $description, $benefits, $usage, $ingredients, $price, $comparePrice, $stock, $availability, $isFeatured, $isBestseller, $status]);
    $productId = $db->lastInsertId();
}

// Remove selected existing images
if (!empty($_POST['remove_images']) && is_array($_POST['remove_images'])) {
    foreach ($_POST['remove_images'] as $imgId) {
        $imgId = (int)$imgId;
        $stmt = $db->prepare("SELECT image_path FROM product_images WHERE id = ? AND product_id = ?");
        $stmt->execute([$imgId, $productId]);
        $row = $stmt->fetch();
        if ($row) {
            $filePath = UPLOAD_DIR . $row['image_path'];
            if (file_exists($filePath)) @unlink($filePath);
            $db->prepare("DELETE FROM product_images WHERE id = ?")->execute([$imgId]);
        }
    }
}

// Handle new image uploads
if (!empty($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $countStmt = $db->prepare("SELECT COUNT(*) FROM product_images WHERE product_id = ?");
    $countStmt->execute([$productId]);
    $existingCount = (int)$countStmt->fetchColumn();

    foreach ($_FILES['images']['name'] as $i => $fileName) {
        if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
        $tmpPath = $_FILES['images']['tmp_name'][$i];
        $mimeType = mime_content_type($tmpPath);
        if (!in_array($mimeType, $allowedTypes)) continue;

        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $safeExt = preg_replace('/[^a-zA-Z0-9]/', '', $ext) ?: 'jpg';
        $newFileName = $slug . '-' . uniqid() . '.' . $safeExt;
        $destPath = UPLOAD_DIR . $newFileName;

        if (move_uploaded_file($tmpPath, $destPath)) {
            if ($i === 0) {
                // Make the first newly uploaded image the primary image for the product
                $db->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?")->execute([$productId]);
                $isPrimary = 1;
            } else {
                $isPrimary = 0;
            }
            $stmt = $db->prepare("INSERT INTO product_images (product_id, image_path, sort_order, is_primary) VALUES (?, ?, ?, ?)");
            $stmt->execute([$productId, $newFileName, $existingCount + $i, $isPrimary]);
        }
    }
}

// Handle variants
// Delete marked variants
if (!empty($_POST['delete_variants']) && is_array($_POST['delete_variants'])) {
    foreach ($_POST['delete_variants'] as $variantId) {
        $db->prepare("DELETE FROM product_variants WHERE id = ? AND product_id = ?")->execute([(int)$variantId, $productId]);
    }
}

// Update existing variants and insert new ones
if (!empty($_POST['variants']) && is_array($_POST['variants'])) {
    foreach ($_POST['variants'] as $key => $variantData) {
        $variantName = clean_input($variantData['name'] ?? '');
        $variantPrice = (float)($variantData['price'] ?? 0);
        $variantStock = (int)($variantData['stock'] ?? 0);
        $variantSort = (int)($variantData['sort_order'] ?? 0);
        
        if (!$variantName || $variantPrice <= 0) continue;
        
        if (strpos($key, 'new_') === 0) {
            // New variant - insert
            $stmt = $db->prepare("INSERT INTO product_variants (product_id, name, price, stock, sort_order, status) VALUES (?, ?, ?, ?, ?, 'active')");
            $stmt->execute([$productId, $variantName, $variantPrice, $variantStock, $variantSort]);
        } else {
            // Existing variant - update
            $variantId = (int)$key;
            $stmt = $db->prepare("UPDATE product_variants SET name=?, price=?, stock=?, sort_order=? WHERE id=? AND product_id=?");
            $stmt->execute([$variantName, $variantPrice, $variantStock, $variantSort, $variantId, $productId]);
        }
    }
}

redirect(SITE_URL . '/admin/products.php?saved=1');
