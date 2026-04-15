<?php
// Basit test - bu PHP çalışıyor mu kontrol et
header('Content-Type: application/json; charset=utf-8');

$response = [
    'status' => 'ok',
    'message' => 'PHP çalışıyor',
    'timestamp' => date('Y-m-d H:i:s'),
    'files' => []
];

// config.php var mı kontrol et
$response['files']['config.php'] = file_exists('config.php') ? 'VAR ✓' : 'YOK ✗';
$response['files']['register.php'] = file_exists('register.php') ? 'VAR ✓' : 'YOK ✗';
$response['files']['login.php'] = file_exists('login.php') ? 'VAR ✓' : 'YOK ✗';

// MySQL bağlantı testi
$response['database'] = [];

$conn = @new mysqli('localhost', 'root', '', '');

if ($conn->connect_error) {
    $response['database']['status'] = 'HATA';
    $response['database']['message'] = $conn->connect_error;
    $response['database']['suggestion'] = 'MySQL servisi çalışıyor mu? Kontrol et: XAMPP üzerinde MySQL Start düğmesine tıkla';
} else {
    $response['database']['status'] = 'OK';
    $response['database']['message'] = 'MySQL sunucusuna bağlandı';
    
    // Veritabanı listesi
    $result = $conn->query("SHOW DATABASES LIKE 'todolist_db'");
    
    if ($result && $result->num_rows > 0) {
        $response['database']['db_exists'] = true;
        $response['database']['db_status'] = 'Veritabanı oluşturulmuş ✓';
    } else {
        $response['database']['db_exists'] = false;
        $response['database']['db_status'] = 'Veritabanı oluşturulmamış ✗';
        $response['database']['fix'] = 'database.sql dosyasını phpMyAdmin üzerinde çalıştır';
    }
}

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
