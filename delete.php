<?php
// /var/www/html/board/delete.php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once 'db.php';

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

try {
    // 삭제 대상 소유주 및 보드 타입 조회
    $f_sql = "SELECT user_id, file_name, board_type FROM posts WHERE id = ?";
    $f_stmt = $conn->prepare($f_sql);
    $f_stmt->execute([$id]);
    $post = $f_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post || $post['user_id'] != $user_id) {
        echo "<script>alert('삭제 권한이 완전히 불허되었습니다.'); history.back();</script>";
        exit;
    }

    // 파일 있으면 리눅스 내 보관함 데이터 완전 파괴 조치
    if (!empty($post['file_name'])) {
        $file_path = 'uploads/' . $post['file_name'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // 소유주 매칭 최종 안전 드롭 처리
    $sql = "DELETE FROM posts WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id, $user_id]);

    echo "<script>alert('게시글이 성공적으로 완전 삭제되었습니다.'); location.href='index.php?board=" . $post['board_type'] . "';</script>";
    exit;

} catch (PDOException $e) {
    die("삭제 처리 장애 발생: " . $e->getMessage());
}
?>