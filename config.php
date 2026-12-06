<?php
session_start();

$host = 'localhost';
$dbname = 'elearning_db';
$dbuser = 'root';
$dbpass = ''; // Set your MySQL password here if required.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php and import database.sql.');
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function logged_in() {
    return isset($_SESSION['user']);
}

function require_login() {
    if (!logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_role($roles) {
    require_login();
    if (!in_array($_SESSION['user']['role'], (array)$roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function flash($message) {
    $_SESSION['flash'] = $message;
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        echo '<div class="notice">' . h($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}
?>
