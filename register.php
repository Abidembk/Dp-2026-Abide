<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'POST gerekli'], JSON_UNESCAPED_UNICODE);
    exit;
}

$fullname = trim($_POST['fullname'] ?? '');
$email = trim(strtolower($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validasyon
if (!$fullname) {
    echo json_encode(['success' => false, 'message' => 'Ad Soyad boş'], JSON_UNESCAPED_UNICODE);
    exit;
}
if (!$email) {
    echo json_encode(['success' => false, 'message' => 'E-posta boş'], JSON_UNESCAPED_UNICODE);
    exit;
}
if ($password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'Şifreler uyuşmuyor'], JSON_UNESCAPED_UNICODE);
    exit;
}
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Şifre min 6 karakter'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Email var mı kontrol
$check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(['success' => false, 'message' => 'Email zaten kayıtlı'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Kaydet
$hash = password_hash($password, PASSWORD_BCRYPT);
$sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$hash')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Kayıt başarılı! Giriş yapabilirsiniz.'], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['success' => false, 'message' => 'Hata: ' . mysqli_error($conn)], JSON_UNESCAPED_UNICODE);
}

mysqli_close($conn);
?>
