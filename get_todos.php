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

$user_id = $_SESSION['user_id'];

// Tüm görevleri al
$stmt = $conn->prepare("SELECT id, title, description, priority, due_date, completed FROM todos WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$todos = [];
while ($row = $result->fetch_assoc()) {
    $todos[] = $row;
}

echo json_encode([
    'success' => true,
    'todos' => $todos
], JSON_UNESCAPED_UNICODE);
?>
