<?php
include 'config.php';
include 'includes/helpers.php';

$email = trim($_POST['email'] ?? '');

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['ok' => false, 'message' => 'Enter a valid email address.']);
}

$stmt = $conn->prepare('INSERT INTO newsletter_subscribers (email) VALUES (?)');
$stmt->bind_param('s', $email);

if ($stmt->execute()) {
    json_response(['ok' => true, 'message' => 'You\'re on the list! Check your inbox for WELCOME50.']);
}

if ($conn->errno === 1062) {
    json_response(['ok' => true, 'message' => 'You\'re already subscribed.']);
}

json_response(['ok' => false, 'message' => 'Something went wrong. Please try again.']);
