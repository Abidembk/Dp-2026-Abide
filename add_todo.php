<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

require 'config.php';

// Oturum kontrolü
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Oturum açmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'POST gerekli'], JSON_UNESCAPED_UNICODE);
    exit;
}

$user_id = $_SESSION['user_id'];
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$priority = trim($_POST['priority'] ?? 'orta');
$due_date = trim($_POST['due_date'] ?? null);

if (!$title) {
    echo json_encode(['success' => false, 'message' => 'Başlık boş'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Görev ekle
$stmt = $conn->prepare("INSERT INTO todos (user_id, title, description, priority, due_date) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $user_id, $title, $description, $priority, $due_date);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Görev eklendi'], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $conn->error], JSON_UNESCAPED_UNICODE);
}
?>
