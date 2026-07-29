<?php
include 'config.php';
include 'includes/helpers.php';

$user_id = require_login();

$stmt = $conn->prepare("
    SELECT r.id, r.months, r.monthly_price, r.status, r.created_at,
           f.name, f.sku, f.image
    FROM rentals r
    JOIN furniture f ON f.id = r.furniture_id
    WHERE r.user_id = ? AND r.status IN ('active', 'returned')
    ORDER BY r.created_at DESC
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$rentals = [];
while ($row = $result->fetch_assoc()) {
    $rentals[] = $row;
}

json_response(['ok' => true, 'rentals' => $rentals]);
