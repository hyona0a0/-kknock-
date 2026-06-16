<?php
// /var/www/html/board/db.php
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // 💡 회원인증 스위치를 전역으로 켭니다.
}

$host = "127.0.0.1";
$user = "board";
$pass = "Seru820892098@";
$db_name = "study_board";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB 연결 실패: " . $e->getMessage());
}
?>