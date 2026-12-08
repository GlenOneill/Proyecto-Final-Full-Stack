<?php
// db.php - Conexión a la base de datos y control de acceso
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_host = "sql312.infinityfree.com";
$db_name = "if0_43150832_astroguide";
$db_user = "if0_43150832";
$db_pass = "0M8HVrLyk9kJ6";

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("<div style='font-family:sans-serif; padding:20px; background:#11172a; color:#fff;'><h3>Error de conexión a la base de datos</h3><p>" . htmlspecialchars($e->getMessage()) . "</p></div>");
}

// Función obligatoria para proteger páginas
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function h($value) { 
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); 
}

function number_es($value) { 
    return number_format((float)$value, 0, ",", "."); 
}
?>