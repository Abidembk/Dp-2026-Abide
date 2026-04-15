<?php
/**
 * ToDoList Veritabanı Setup Dosyası
 * Bu dosya veritabanını otomatik olarak oluşturur
 */

header('Content-Type: text/html; charset=utf-8');

// Bağlantı ayarları
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'todolist_db';

// MySQL'e bağlan (veritabanı olmadan)
$conn = @new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die('
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; border-left: 4px solid #dc3545; margin: 20px 0; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; border-left: 4px solid #28a745; margin: 20px 0; }
        h1 { color: #333; }
    </style>
    <div class="container">
        <h1>❌ Bağlantı Hatası</h1>
        <div class="error">
            <strong>MySQL Servisi Çalışmıyor!</strong><br>
            Lütfen XAMPP Kontrol Panelinden MySQL\'i başlat.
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
    .step { margin: 20px 0; padding: 15px; background: #f9f9f9; border-left: 4px solid #007bff; }
    h1 { color: #333; }
    .ok { color: #28a745; }
    code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
</style>
<div class="container">
    <h1>🗄️ ToDoList Veritabanı Kurulumu</h1>
';

// Veritabanını kontrol et
$database_exists = false;
$db_check = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . $dbname . "'");

if ($db_check && $db_check->num_rows > 0) {
    $database_exists = true;
    echo '<div class="success">✓ <code>' . $dbname . '</code> veritabanı zaten var</div>';
} else {
    echo '<div class="step">
        <strong>Adım 1: Veritabanı Oluşturuluyor...</strong><br>';
    
    if ($conn->query("CREATE DATABASE IF NOT EXISTS " . $dbname)) {
        echo '<span class="ok">✓ Veritabanı oluşturuldu</span>';
        $database_exists = true;
    } else {
        echo '<span style="color: #dc3545;">✗ Veritabanı oluşturma başarısız: ' . $conn->error . '</span>';
    }
    echo '</div>';
}

// Veritabanını seç
if ($database_exists) {
    $conn->select_db($dbname);
    
    echo '<div class="step">
        <strong>Adım 2: Tablolar Oluşturuluyor...</strong><br>';
    
    // SQL komutları
    $sql_commands = [
        // Users Tablosu
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            fullname VARCHAR(100) NOT NULL,
            email VARCHAR(120) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" => "users",
        
        // Todos Tablosu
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
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user (user_id),
            INDEX idx_completed (completed)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" => "todos",
        
        // Habits Tablosu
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
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" => "habits",
        
        // Habit Logs Tablosu
        "CREATE TABLE IF NOT EXISTS habit_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            habit_id INT NOT NULL,
            completed_date DATE NOT NULL,
            completed BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (habit_id) REFERENCES habits(id) ON DELETE CASCADE,
            UNIQUE KEY unique_habit_date (habit_id, completed_date),
            INDEX idx_habit (habit_id),
            INDEX idx_date (completed_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" => "habit_logs"
    ];
    
    $success_count = 0;
    foreach ($sql_commands as $sql => $table_name) {
        if ($conn->query($sql)) {
            echo '<span class="ok">✓ ' . $table_name . ' tablosu oluşturuldu</span><br>';
            $success_count++;
        } else {
            echo '<span style="color: #dc3545;">✗ ' . $table_name . ' hatası: ' . $conn->error . '</span><br>';
        }
    }
    
    echo '</div>';
    
    if ($success_count == 4) {
        echo '
        <div class="success">
            <h2>✓ Kuruluş Başarılı!</h2>
            <p>Tüm tablolar oluşturulmuştur.</p>
            <p><strong>Şimdi yapman gerekenler:</strong></p>
            <ol>
                <li>Bu sayfayı kapat</li>
                <li><a href="register.html" style="color: #007bff; text-decoration: none;"><code>http://localhost/todolist/register.html</code></a> adresine git</li>
                <li>Hesap oluştur</li>
                <li>Giriş yap ve kullan!</li>
            </ol>
        </div>';
    }
} else {
    echo '<div class="error">✗ Veritabanı oluşturulamadı</div>';
}

$conn->close();

echo '</div>';
?>
