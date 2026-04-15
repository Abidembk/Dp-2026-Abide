<?php
header('Content-Type: application/json; charset=utf-8');

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'todolist_db';

$response = ['installed' => false];

// MySQL'e bağlan
$conn = @new mysqli($host, $user, $pass);

if (!$conn->connect_error) {
    // Veritabanı var mı kontrol et
    $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . $dbname . "'");
    
    if ($result && $result->num_rows > 0) {
        // Veritabanını seç
        $conn->select_db($dbname);
        
        // Tüm tablolar var mı?
        $check_tables = $conn->query("SELECT COUNT(*) as count FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '" . $dbname . "'");
        $tables = $check_tables->fetch_assoc();
        
        if ($tables['count'] >= 4) {
            $response['installed'] = true;
        }
    }
}

echo json_encode($response);
?>
