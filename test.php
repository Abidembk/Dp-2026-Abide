<?php
header('Content-Type: application/json; charset=utf-8');

// Veritabanı bağlantısı kontrol et
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'todolist_db');

$result = [
    'php_version' => phpversion(),
    'database' => []
];

// MySQL bağlantı testi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    $result['database']['status'] = 'HATA';
    $result['database']['message'] = 'MySQL sunucusuna bağlanılamıyor: ' . $conn->connect_error;
} else {
    $result['database']['status'] = 'OK';
    $result['database']['message'] = 'MySQL sunucusu bağlı';
    
    // Veritabanının olup olmadığını kontrol et
    $dbCheck = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'");
    
    if ($dbCheck->num_rows > 0) {
        $result['database']['db_status'] = 'VAR';
        $result['database']['db_message'] = DB_NAME . ' veritabanı mevcut';
        
        // Veritabanına bağlan
        $conn->select_db(DB_NAME);
        
        // Tabloları kontrol et
        $tables = ['users', 'todos', 'habits', 'habit_logs'];
        $result['database']['tables'] = [];
        
        foreach ($tables as $table) {
            $check = $conn->query("SHOW TABLES LIKE '" . $table . "'");
            if ($check->num_rows > 0) {
                $result['database']['tables'][$table] = 'OK';
            } else {
                $result['database']['tables'][$table] = 'EKSIK';
            }
        }
    } else {
        $result['database']['db_status'] = 'YOK';
        $result['database']['db_message'] = DB_NAME . ' veritabanı oluşturulmamış!';
    }
}

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
