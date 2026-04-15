<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);
session_start();

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'POST gerekli'], JSON_UNESCAPED_UNICODE);
    exit;
}

$email = trim(strtolower($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

// Validasyon
if (!$email) {
    echo json_encode(['success' => false, 'message' => 'E-posta boş'], JSON_UNESCAPED_UNICODE);
    exit;
}
if (!$password) {
    echo json_encode(['success' => false, 'message' => 'Şifre boş'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Kullanıcı ara - SQL Injection önlemek için prepared statement
$stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Kullanıcı bulunamadı'], JSON_UNESCAPED_UNICODE);
    exit;
}

$user = $result->fetch_assoc();

// Şifre doğrula
if (!password_verify($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Şifre yanlış'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Session oluştur
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['fullname'];
$_SESSION['user_email'] = $email;

echo json_encode([
    'success' => true,
    'message' => 'Giriş başarılı',
    'user_id' => $user['id'],
    'user_name' => $user['fullname'],
    'user_email' => $email
], JSON_UNESCAPED_UNICODE);

mysqli_close($conn);
?>

