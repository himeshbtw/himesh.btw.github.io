<?php
include 'config.php';
include 'includes/helpers.php';

if (!isset($_SESSION['user_id'])) {
    json_response(['ok' => true, 'count' => 0, 'items' => [], 'total' => 0]);
}

$user_id = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT r.id, r.months, r.monthly_price, r.status,
           f.name, f.sku, f.image, f.code
    FROM rentals r
    JOIN furniture f ON f.id = r.furniture_id
    WHERE r.user_id = ? AND r.status = 'pending'
    ORDER BY r.created_at DESC
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $items[] = [
        'id'            => (int) $row['id'],
        'name'          => $row['name'],
        'sku'           => $row['sku'],
        'image'         => $row['image'],
        'code'          => $row['code'],
        'months'        => (int) $row['months'],
        'monthly_price' => (float) $row['monthly_price'],
    ];
    $total += (float) $row['monthly_price'];
}

json_response([
    'ok'    => true,
    'count' => count($items),
    'items' => $items,
    'total' => round($total, 2),
]);
