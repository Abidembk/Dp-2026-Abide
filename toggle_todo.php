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
$todo_id = intval($_POST['id'] ?? 0);

if (!$todo_id) {
    echo json_encode(['success' => false, 'message' => 'Görev ID boş'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Görevi tamamla/tamamlanmamış yap
$stmt = $conn->prepare("UPDATE todos SET completed = NOT completed WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $todo_id, $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Görev güncellendi'], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası'], JSON_UNESCAPED_UNICODE);
}
?>
