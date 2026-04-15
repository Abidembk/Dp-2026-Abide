<?php
header('Content-Type: application/json; charset=utf-8');

require 'config.php';

// Veritabanını kontrol et
$check_db = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'todolist_db'");

$response = ['status' => 'pending'];

if (!$check_db || $check_db->num_rows == 0) {
    $response['status'] = 'error';
    $response['message'] = 'Veritabanı oluşturulmamış!';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// Test kullanıcı oluştur (eğer yoksa)
$conn->select_db('todolist_db');

$test_email = 'test@example.com';
$test_password = password_hash('123456', PASSWORD_BCRYPT);
$test_name = 'Test Kullanıcısı';

// Kullanıcı zaten var mı kontrol et
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $test_email);
$check->execute();

if ($check->get_result()->num_rows == 0) {
    // Yeni kullanıcı ekle
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $test_name, $test_email, $test_password);
    
    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'Kurulum başarılı!';
        $response['test_user'] = [
            'email' => $test_email,
            'password' => '123456',
            'fullname' => $test_name
        ];
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Kullanıcı oluşturulamadı: ' . $conn->error;
    }
} else {
    $response['status'] = 'success';
    $response['message'] = 'Sistem hazır! (Test kullanıcısı zaten var)';
    $response['test_user'] = [
        'email' => $test_email,
        'password' => '123456'
    ];
}

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
