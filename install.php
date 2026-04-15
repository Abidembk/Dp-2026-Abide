<?php
/**
 * ToDoList Veritabanı Full Setup
 * Bu script tüm tabloları oluşturur
 */

header('Content-Type: text/html; charset=utf-8');

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'todolist_db';

// Bağlantı yap
$conn = @new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die('
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; border-left: 4px solid #dc3545; }
    </style>
    <div class="container">
        <h1>❌ MySQL Hatası</h1>
        <div class="error">
            <strong>MySQL\'e bağlanılamıyor!</strong><br>' . $conn->connect_error . '
        </div>
    </div>
    ');
}

echo '
<style>
    body { font-family: Arial; padding: 20px; background: #f5f5f5; }
    .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
    .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; border-left: 4px solid #28a745; margin: 20px 0; }
    .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; border-left: 4px solid #dc3545; margin: 20px 0; }
    .step { margin: 15px 0; padding: 12px; background: #f9f9f9; border-left: 4px solid #007bff; }
    h1 { color: #333; }
    .ok { color: #28a745; font-weight: bold; }
    code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; font-family: monospace; }
    a { color: #007bff; text-decoration: none; margin-top: 20px; display: inline-block; }
    a:hover { text-decoration: underline; }
</style>
<div class="container">
    <h1>🗄️ Veritabanı Setup</h1>
';

// 1. Veritabanı oluştur
echo '<div class="step"><strong>1️⃣ Veritabanı oluşturuluyor...</strong><br>';

if ($conn->query("CREATE DATABASE IF NOT EXISTS " . $dbname)) {
    echo '<span class="ok">✓ ' . $dbname . ' veritabanı oluşturuldu</span><br>';
} else {
    echo '<span style="color: #dc3545;">✗ Hata: ' . $conn->error . '</span>';
}

echo '</div>';

// Veritabanını seç
$conn->select_db($dbname);

// 2. Eski tabloları sil
echo '<div class="step"><strong>2️⃣ Eski tablolar temizleniyor...</strong><br>';

$old_tables = ['habit_logs', 'habits', 'todos', 'users'];
foreach ($old_tables as $table) {
    if ($conn->query("DROP TABLE IF EXISTS " . $table)) {
        echo '<span class="ok">✓ ' . $table . ' tablosu kaldırıldı</span><br>';
    }
}

echo '</div>';

// 3. Tabloları oluştur
echo '<div class="step"><strong>3️⃣ Tablolar oluşturuluyor...</strong><br>';

$tables = [
    [
        'name' => 'users',
        'sql' => "CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            fullname VARCHAR(100) NOT NULL,
            email VARCHAR(120) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ],
    [
        'name' => 'todos',
        'sql' => "CREATE TABLE todos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            completed BOOLEAN DEFAULT FALSE,
            priority ENUM('düşük', 'orta', 'yüksek') DEFAULT 'orta',
            due_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user (user_id),
            INDEX idx_completed (completed)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ],
    [
        'name' => 'habits',
        'sql' => "CREATE TABLE habits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            category VARCHAR(100),
            frequency ENUM('günlük', 'haftalık', 'aylık') DEFAULT 'günlük',
            streak INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ],
    [
        'name' => 'habit_logs',
        'sql' => "CREATE TABLE habit_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            habit_id INT NOT NULL,
            completed_date DATE NOT NULL,
            completed BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (habit_id) REFERENCES habits(id) ON DELETE CASCADE,
            UNIQUE KEY unique_habit_date (habit_id, completed_date),
            INDEX idx_habit (habit_id),
            INDEX idx_date (completed_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ]
];

$success = 0;
foreach ($tables as $table) {
    if ($conn->query($table['sql'])) {
        echo '<span class="ok">✓ ' . $table['name'] . ' tablosu oluşturuldu</span><br>';
        $success++;
    } else {
        echo '<span style="color: #dc3545;">✗ ' . $table['name'] . ' hatası: ' . $conn->error . '</span><br>';
    }
}

echo '</div>';

// Sonuç
if ($success == 4) {
    echo '<div class="success">
        <h2>✅ Kurulum Başarılı!</h2>
        <p>Tüm tablolar hazır. Şimdi kayıt sistemi çalışacak.</p>
        <p><strong>Sonra yapacağın:</strong></p>
        <ol>
            <li><a href="register.html">Kayıt Ol sayfasına git</a></li>
            <li>Formu doldur (Ad, Email, Şifre)</li>
            <li>Kayıt Ol\'a tıkla</li>
            <li>Giriş yap ve kullan</li>
        </ol>
    </div>';
} else {
    echo '<div class="error">
        <h2>⚠️ Sorun Var!</h2>
        <p>Bazı tablolar oluşturulamadı. Lütfen yukarıdaki hataları kontrol et.</p>
    </div>';
}

$conn->close();

echo '</div>';
?>
