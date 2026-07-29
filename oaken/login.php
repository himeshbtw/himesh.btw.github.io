<?php
include 'config.php';
header('Content-Type: application/json');

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if (!$email || !$pass) {
    echo json_encode(['ok' => false, 'message' => 'Enter your email and password.']);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['ok' => false, 'message' => 'No account found with that email.']);
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($pass, $user['password'])) {
    echo json_encode(['ok' => false, 'message' => 'Incorrect password.']);
    exit;
}

$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['name'];

echo json_encode(['ok' => true, 'message' => 'Good to see you again, ' . $user['name'] . '.']);

$stmt->close();
$conn->close();
