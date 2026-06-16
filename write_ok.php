<?php
// /var/www/html/board/write_ok.php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("정상적인 접근이 아닙니다.");
}

$user_id = $_SESSION['user_id']; // 💡 인증 정보 가로채기
$board_type = $_POST['board_type'] ?? 'free';
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';

$file_name = null;
$file_org_name = null;

if (isset($_FILES['upfile']) && $_FILES['upfile']['error'] === UPLOAD_ERR_OK) {
    $file_org_name = $_FILES['upfile']['name'];
    $file_tmp = $_FILES['upfile']['tmp_name'];
    $file_name = time() . '_' . $file_org_name;
    
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    move_uploaded_file($file_tmp, $upload_dir . $file_name);
}

try {
    $sql = "INSERT INTO posts (user_id, board_type, title, content, file_name, file_org_name) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id, $board_type, $title, $content, $file_name, $file_org_name]);
    
    header("Location: index.php?board=" . $board_type);
    exit;
} catch (PDOException $e) {
    die("게시글 저장 에러: " . $e->getMessage());
}
?>