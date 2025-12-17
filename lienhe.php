<?php
header('Content-Type: application/json; charset=utf-8');

$mysqli = new mysqli("localhost", "root", "", "foodfast");
if ($mysqli->connect_error) {
    echo json_encode(['success' => false]);
    exit;
}
$mysqli->set_charset("utf8mb4");

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($name === '' || $email === '' || $content === '') {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO lienhe (name, email, phone, content) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $content);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}

$stmt->close();
$mysqli->close();
