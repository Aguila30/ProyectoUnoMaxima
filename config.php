<?php
// config.php
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'papeleria';
$DB_USER = 'root';
$DB_PASS = '';
$DB_CHAR = 'utf8mb4';

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHAR";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // En producción no mostrar $e->getMessage()
    die("Error de conexión a la base de datos.");
}

// Función helper para redirecciones con mensaje simple (opcional)
function flash($msg) {
    $_SESSION['flash'] = $msg;
}
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $m = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $m;
    }
    return null;
}
