<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once 'db.php';

// view.php에서 보낸 파일 소속 게시글의 ID 받기
$id = $_GET['id'] ?? null;
if (!$id) {
    die("잘못된 접근입니다.");
}

try {
    // DB에서 해당 게시글의 파일 정보를 조회
    $sql = "SELECT file_name, file_org_name FROM posts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $file_info = $stmt->fetch(PDO::FETCH_ASSOC);

    // 파일이 없거나 DB 정보가 비어있다면 처리 중단
    if (!$file_info || empty($file_info['file_name'])) {
        echo "<script>alert('첨부파일이 존재하지 않는 게시글입니다.'); history.back();</script>";
        exit;
    }

    $file_name = $file_info['file_name'];          // 서버에 저장된 고유 파일명
    $file_org_name = $file_info['file_org_name'];  // 사용자가 올릴 때의 원래 파일명
    $file_path = 'uploads/' . $file_name;          // 실제 파일이 저장된 경로

    // 파일이 물리적으로 uploads 폴더에 존재하는지 검증
    if (!file_exists($file_path)) {
        echo "<script>alert('서버에 실제 파일이 존재하지 않습니다. (삭제되었거나 권한 오류)'); history.back();</script>";
        exit;
    }

    //브라우저에게 파일로 다운로드해라라고 선언하는 헤더 설정
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . iconv('UTF-8', 'EUC-KR//IGNORE', $file_org_name) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));

    // 파일을 읽어서 브라우저로 전송
    readfile($file_path);
    exit;

} catch (PDOException $e) {
    die("파일 다운로드 중 시스템 장애 발생: " . $e->getMessage());
}
?>