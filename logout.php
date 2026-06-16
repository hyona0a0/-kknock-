<?php
// /var/www/html/board/logout.php
require_once 'db.php';
session_destroy(); // 메모리에 등록된 세션 포인트를 통째로 초기화하여 로그아웃
header("Location: login.php");
exit;
?>