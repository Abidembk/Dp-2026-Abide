<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);

$response = [
    'step1_mysql_baglanti' => false,
    'step2_db_olustur' => false,
    'step3_tablolar' => false,
    'hata' => null,
    'messages' => []
];

// ADIM 1: MySQL'e bağlan
$conn = @new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    $response['hata'] = 'MYSQL ÇALIŞMIYOR: ' . $conn->connect_error;
    $response['cozum'] = 'XAMPP Control Panel\'de MySQL\' Start tuşuna tıklayın';
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

$response['step1_mysql_baglanti'] = true;
$response['messages'][] = '✓ MySQL sunucusuna bağlandı';

// ADIM 2: Veritabanı var mı kontrol et ve gerekirse oluştur
$db_name = 'todolist_db';
$check_db = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$db_name'");

if (!$check_db || $check_db->num_rows == 0) {
    // Veritabanı yok, oluştur
    if ($conn->query("CREATE DATABASE IF NOT EXISTS $db_name")) {
        $response['messages'][] = '✓ Veritabanı oluşturuldu';
    } else {
        $response['hata'] = 'Veritabanı oluşturulamadı: ' . $conn->error;
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
} else {
    $response['messages'][] = '✓ Veritabanı zaten mevcut';
}

$conn->select_db($db_name);
$response['step2_db_olustur'] = true;

// ADIM 3: Tabloları oluştur
$sql_commands = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(100) NOT NULL,
        email VARCHAR(120) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS todos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        completed BOOLEAN DEFAULT FALSE,
        priority ENUM('düşük', 'orta', 'yüksek') DEFAULT 'orta',
        due_date DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS habits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        category VARCHAR(100),
        frequency ENUM('günlük', 'haftalık', 'aylık') DEFAULT 'günlük',
        streak INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS habit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        habit_id INT NOT NULL,
        completed_date DATE NOT NULL,
        completed BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (habit_id) REFERENCES habits(id) ON DELETE CASCADE,
        UNIQUE KEY unique_habit_date (habit_id, completed_date)
    )"
];

$tables_created = 0;
foreach ($sql_commands as $cmd) {
    if ($conn->query($cmd)) {
        $tables_created++;
    }
}

if ($tables_created == 4) {
    $response['step3_tablolar'] = true;
    $response['messages'][] = "✓ Tüm tablolar oluşturuldu ($tables_created/4)";
}

$response['status'] = 'success';
$response['sonuc'] = 'Veritabanı başarıyla kuruldu! Şimdi giriş yapmayı deneyebilirsiniz.';

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();
?>
