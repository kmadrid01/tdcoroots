<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin_login();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE products SET deleted_at = NULL WHERE id = ?");
    $stmt->execute([$id]);
}
redirect(SITE_URL . '/admin/products.php?view=trash&restored=1');
