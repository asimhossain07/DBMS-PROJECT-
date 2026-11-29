<?php
$host     = "127.0.0.1";
$port     = "3306";
$dbname   = "GarageServiceDB";
$user     = "root";
$password = "";

function connectGarageDb($host, $port, $dbname, $user, $password) {
    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    try {
        $serverPdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $password, $opts);
    } catch (PDOException $e) {
        $serverPdo = new PDO("mysql:host=localhost;charset=utf8mb4", $user, $password, $opts);
        $host = "localhost";
    }
    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $password, $opts);

    $check = $pdo->query("SHOW TABLES LIKE 'Customer'")->fetchColumn();
    if (!$check) {
        $sqlFile = __DIR__ . "/database.sql";
        if (file_exists($sqlFile)) {
            $pdo->exec(file_get_contents($sqlFile));
        }
    }
    return $pdo;
}

try {
    $pdo = connectGarageDb($host, $port, $dbname, $user, $password);
} catch (PDOException $e) {
    die("<h3>Database connection failed</h3>
         <p>1) Start <b>Apache</b> and <b>MySQL</b> in XAMPP Control Panel.<br>
            2) Open <b>http://localhost/garage-project/</b> in your browser.</p>
         <pre>" . htmlspecialchars($e->getMessage()) . "</pre>");
}

$GENDERS       = ["Male", "Female", "Other"];
$SERVICE_TYPES = ["Maintenance", "Repair", "Electrical", "Detailing"];
$ORDER_STATUS  = ["Pending", "In Progress", "Completed"];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function taka($value) {
    $v = (float)$value;
    return ($v == (int)$v) ? number_format($v, 0) : number_format($v, 2);
}

function post($key) {
    $v = trim((string)($_POST[$key] ?? ''));
    return ($v === '') ? null : $v;
}

function go($page, $message, $type = "ok") {
    header("Location: $page?$type=" . urlencode($message));
    exit;
}
