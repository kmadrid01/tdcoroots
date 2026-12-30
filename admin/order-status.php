<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $validStatuses = ['pending','confirmed','processing','shipped','delivered','cancelled'];
    if ($id && in_array($status, $validStatuses)) {
        $db = getDB();
        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
}
redirect($_SERVER['HTTP_REFERER'] ?? SITE_URL . '/admin/orders.php');
