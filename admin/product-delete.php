<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin_login();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $db = getDB();
    if (!empty($_GET['permanent'])) {
        // Permanent delete: remove image files and the row (images/variants cascade)
        $images = get_product_images($id);
        foreach ($images as $img) {
            $filePath = UPLOAD_DIR . $img['image_path'];
            if (file_exists($filePath)) @unlink($filePath);
        }
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        redirect(SITE_URL . '/admin/products.php?view=trash&purged=1');
    }
    // Soft delete: move to trash (restorable)
    $stmt = $db->prepare("UPDATE products SET deleted_at = NOW() WHERE id = ?");
    $stmt->execute([$id]);
}
redirect(SITE_URL . '/admin/products.php?deleted=1');
