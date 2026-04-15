<?php
// Veritabanı ayarları
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'todolist_db';

// Bağlantı oluştur
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Bağlantı hatası kontrolü
if (!$conn) {
    die('{"success":false,"message":"Veritabanı bağlantısı başarısız: ' . mysqli_connect_error() . '"}');
}

// Charset ayarı
mysqli_set_charset($conn, "utf8mb4");
?>
