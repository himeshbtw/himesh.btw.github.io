<?php
include 'config.php';
include 'includes/helpers.php';

$user_id = require_login();
$rental_id = (int) ($_POST['rental_id'] ?? 0);

if (!$rental_id) {
    json_response(['ok' => false, 'message' => 'Invalid item.']);
}

$stmt = $conn->prepare("DELETE FROM rentals WHERE id = ? AND user_id = ? AND status = 'pending'");
$stmt->bind_param('ii', $rental_id, $user_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    json_response(['ok' => true, 'message' => 'Item removed from cart.']);
}

json_response(['ok' => false, 'message' => 'Item not found in your cart.']);
