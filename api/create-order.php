<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);

if (!$payload || empty($payload['items']) || empty($payload['customer'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid order payload.']);
    exit;
}

$customer = $payload['customer'];
$items = $payload['items'];
$channel = in_array($payload['channel'] ?? '', ['whatsapp', 'telegram']) ? $payload['channel'] : 'whatsapp';

$fullName = clean_input($customer['full_name'] ?? '');
$email = filter_var($customer['email'] ?? '', FILTER_VALIDATE_EMAIL) ? $customer['email'] : '';
$phone = clean_input($customer['phone'] ?? '');
$country = clean_input($customer['country'] ?? '');
$state = clean_input($customer['state'] ?? '');
$city = clean_input($customer['city'] ?? '');
$address = clean_input($customer['address'] ?? '');
$zip = clean_input($customer['zip_code'] ?? '');
$notes = clean_input($customer['notes'] ?? '');

if (!$fullName || !$email || !$phone || !$address) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required customer information.']);
    exit;
}

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += (float)$item['price'] * (int)$item['qty'];
}
$deliveryFee = DELIVERY_FEE;
$total = $subtotal + $deliveryFee;

try {
    $db = getDB();
    $db->beginTransaction();

    // Create or reuse customer
    $stmt = $db->prepare("INSERT INTO customers (full_name, email, phone, country, state, city, address, zip_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$fullName, $email, $phone, $country, $state, $city, $address, $zip]);
    $customerId = $db->lastInsertId();

    $orderNumber = generate_order_number();
    $stmt = $db->prepare("INSERT INTO orders (order_number, customer_id, full_name, email, phone, country, state, city, address, zip_code, notes, subtotal, delivery_fee, total, channel, status)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$orderNumber, $customerId, $fullName, $email, $phone, $country, $state, $city, $address, $zip, $notes, $subtotal, $deliveryFee, $total, $channel]);
    $orderId = $db->lastInsertId();

    $itemStmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
    $soldStmt = $db->prepare("UPDATE products SET sold_count = sold_count + ? WHERE id = ?");

    foreach ($items as $item) {
        $productId = isset($item['id']) ? (int)$item['id'] : null;
        $qty = (int)$item['qty'];
        $price = (float)$item['price'];
        $itemStmt->execute([$orderId, $productId, clean_input($item['name']), $price, $qty, $price * $qty]);
        if ($productId) {
            $soldStmt->execute([$qty, $productId]);
        }
    }

    $db->commit();
    echo json_encode(['success' => true, 'order_number' => $orderNumber]);
} catch (Exception $e) {
    if ($db->inTransaction()) $db->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not save order. Please try again.']);
}
