<?php
/**
 * Tdcoroots - Shared Helper Functions
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function money($amount) {
    return CURRENCY_SYMBOL . number_format((float)$amount, 2);
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    return $text ?: 'n-a';
}

/**
 * Return a usable image URL for a product image row/path.
 * Falls back to a generated SVG placeholder if the file doesn't exist.
 */
function resolve_image($path, $label = 'Tdcoroots', $variant = 0) {
    if ($path) {
        $fullPath = UPLOAD_DIR . $path;
        if (file_exists($fullPath)) {
            return UPLOAD_URL . rawurlencode($path);
        }
    }
    $seed = $variant + (is_string($path) ? crc32($path) : 0);
    return SITE_URL . '/assets/placeholder.php?text=' . rawurlencode($label) . '&seed=' . ($seed % 6);
}

function get_categories($activeOnly = true) {
    $db = getDB();
    $sql = "SELECT * FROM categories" . ($activeOnly ? " WHERE status = 'active'" : "") . " ORDER BY name ASC";
    return $db->query($sql)->fetchAll();
}

function get_category_by_slug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE slug = ? LIMIT 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function get_product_primary_image($productId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT image_path FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC LIMIT 1");
    $stmt->execute([$productId]);
    $row = $stmt->fetch();
    return $row ? $row['image_path'] : null;
}

function get_product_images($productId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC");
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

function get_products($args = []) {
    $db = getDB();
    $where = ["p.status = 'active'", "p.deleted_at IS NULL"];
    $params = [];

    if (!empty($args['category'])) {
        $where[] = "c.slug = ?";
        $params[] = $args['category'];
    }
    if (!empty($args['search'])) {
        $where[] = "(p.name LIKE ? OR p.short_description LIKE ?)";
        $params[] = '%' . $args['search'] . '%';
        $params[] = '%' . $args['search'] . '%';
    }
    if (!empty($args['featured'])) {
        $where[] = "p.is_featured = 1";
    }
    if (!empty($args['bestseller'])) {
        $where[] = "p.is_bestseller = 1";
    }
    if (isset($args['min_price'])) {
        $where[] = "p.price >= ?";
        $params[] = $args['min_price'];
    }
    if (isset($args['max_price'])) {
        $where[] = "p.price <= ?";
        $params[] = $args['max_price'];
    }
    if (!empty($args['exclude_id'])) {
        $where[] = "p.id != ?";
        $params[] = $args['exclude_id'];
    }

    $orderBy = "p.created_at DESC";
    switch ($args['sort'] ?? '') {
        case 'price_low': $orderBy = "p.price ASC"; break;
        case 'price_high': $orderBy = "p.price DESC"; break;
        case 'alphabetical': $orderBy = "p.name ASC"; break;
        case 'newest': $orderBy = "p.created_at DESC"; break;
        case 'bestselling': $orderBy = "p.sold_count DESC"; break;
    }

    $limit = '';
    if (!empty($args['limit'])) {
        $limit = " LIMIT " . (int)$args['limit'];
        if (!empty($args['offset'])) {
            $limit .= " OFFSET " . (int)$args['offset'];
        }
    }

    $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY $orderBy $limit";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    foreach ($products as &$product) {
        $product['primary_image'] = get_product_primary_image($product['id']);
    }
    return $products;
}

function count_products($args = []) {
    $db = getDB();
    $where = ["p.status = 'active'", "p.deleted_at IS NULL"];
    $params = [];

    if (!empty($args['category'])) {
        $where[] = "c.slug = ?";
        $params[] = $args['category'];
    }
    if (!empty($args['search'])) {
        $where[] = "(p.name LIKE ? OR p.short_description LIKE ?)";
        $params[] = '%' . $args['search'] . '%';
        $params[] = '%' . $args['search'] . '%';
    }
    if (!empty($args['featured'])) {
        $where[] = "p.is_featured = 1";
    }
    if (!empty($args['bestseller'])) {
        $where[] = "p.is_bestseller = 1";
    }
    if (isset($args['min_price'])) {
        $where[] = "p.price >= ?";
        $params[] = $args['min_price'];
    }
    if (isset($args['max_price'])) {
        $where[] = "p.price <= ?";
        $params[] = $args['max_price'];
    }

    $sql = "SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE " . implode(' AND ', $where);
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
}

function get_product_by_slug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug
                           FROM products p LEFT JOIN categories c ON p.category_id = c.id
                           WHERE p.slug = ? AND p.status = 'active' AND p.deleted_at IS NULL LIMIT 1");
    $stmt->execute([$slug]);
    $product = $stmt->fetch();
    if ($product) {
        $product['images'] = get_product_images($product['id']);
    }
    return $product;
}

function get_testimonials() {
    $db = getDB();
    return $db->query("SELECT * FROM testimonials WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();
}

function generate_order_number() {
    return 'SHM-' . date('ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

function redirect($path) {
    header('Location: ' . $path);
    exit;
}

function is_admin_logged_in() {
    return isset($_SESSION[ADMIN_SESSION_KEY]);
}

function require_admin_login() {
    if (!is_admin_logged_in()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf($token) {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}

function clean_input($str) {
    return trim(strip_tags($str ?? ''));
}
