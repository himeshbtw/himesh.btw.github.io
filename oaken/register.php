<?php
include 'config.php';
header('Content-Type: application/json');

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if (!$name || !$email || !$pass) {
    echo json_encode(['ok' => false, 'message' => 'All fields are required.']);
    exit;
}

// check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(['ok' => false, 'message' => 'An account with that email already exists.']);
    exit;
}
$stmt->close();

$hashed = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashed);

if ($stmt->execute()) {
    $_SESSION['user_id']   = $stmt->insert_id;
    $_SESSION['user_name'] = $name;
    echo json_encode(['ok' => true, 'message' => 'Welcome to Oaken, ' . $name . '.']);
} else {
    echo json_encode(['ok' => false, 'message' => 'Something went wrong. Please try again.']);
}

$stmt->close();
$conn->close();
