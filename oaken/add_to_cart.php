<?php
include 'config.php';
include 'includes/helpers.php';

$user_id = require_login();

$furniture_id = (int) ($_POST['furniture_id'] ?? 0);
$months       = (int) ($_POST['months'] ?? 6);

if (!$furniture_id || !in_array($months, [3, 6, 12], true)) {
    json_response(['ok' => false, 'message' => 'Invalid selection.']);
}

$dup = $conn->prepare("SELECT id FROM rentals WHERE user_id = ? AND furniture_id = ? AND status = 'pending'");
$dup->bind_param('ii', $user_id, $furniture_id);
$dup->execute();
if ($dup->get_result()->num_rows > 0) {
    json_response(['ok' => false, 'message' => 'This item is already in your cart.']);
}

$stmt = $conn->prepare('SELECT name, price FROM furniture WHERE id = ? AND status = ?');
$available = 'available';
$stmt->bind_param('is', $furniture_id, $available);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    json_response(['ok' => false, 'message' => 'Item not found or unavailable.']);
}

$item = $result->fetch_assoc();
$finalPrice = calc_monthly_price((float) $item['price'], $months);

$stmt = $conn->prepare("INSERT INTO rentals (user_id, furniture_id, months, monthly_price, status) VALUES (?, ?, ?, ?, 'pending')");
$stmt->bind_param('iiid', $user_id, $furniture_id, $months, $finalPrice);

if ($stmt->execute()) {
    json_response([
        'ok'      => true,
        'message' => $item['name'] . ' — ' . $months . ' month term ($' . number_format($finalPrice, 0) . '/mo)',
    ]);
}

json_response(['ok' => false, 'message' => 'Could not add to cart. Please try again.']);
