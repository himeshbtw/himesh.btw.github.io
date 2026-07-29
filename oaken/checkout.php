<?php
include 'config.php';
include 'includes/helpers.php';

$user_id = require_login();

$stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM rentals WHERE user_id = ? AND status = 'pending'");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$count = (int) $stmt->get_result()->fetch_assoc()['cnt'];

if ($count === 0) {
    json_response(['ok' => false, 'message' => 'Your cart is empty.']);
}

$stmt = $conn->prepare("UPDATE rentals SET status = 'active' WHERE user_id = ? AND status = 'pending'");
$stmt->bind_param('i', $user_id);

if ($stmt->execute()) {
    json_response([
        'ok'      => true,
        'message' => 'Your rental order is confirmed! We\'ll contact you within 48 hours to schedule delivery.',
        'count'   => $count,
    ]);
}

json_response(['ok' => false, 'message' => 'Checkout failed. Please try again.']);
