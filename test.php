<?php
// /var/www/html/board/test.php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once 'db.php';

if (!isset($_SESSION['user_id'])) { die("인증 권한 만료."); }

$id = $_GET['id'] ?? null;
if (!$id) { die("잘못된 파라미터."); }

try {
    $sql = "SELECT file_name, file_org_name FROM posts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $file_info = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$file_info || empty($file_info['file_name'])) {
        echo "<script>alert('첨부파일이 부재합니다.'); history.back();</script>";
        exit;
    }

    $file_path = 'uploads/' . $file_info['file_name'];

    if (!file_exists($file_path)) {
        echo "<script>alert('스토리지 내 물리 파일 유실 오류.'); history.back();</script>";
        exit;
    }

    // 브라우저 렌더링 우회, 바이너리 강제 다운로드 스트림 선언
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . iconv('UTF-8', 'EUC-KR//IGNORE', $file_info['file_org_name']) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));

    readfile($file_path);
    exit;

} catch (PDOException $e) {
    die("다운로드 처리 실패: " . $e->getMessage());
}
?>