<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once 'db.php';

// 어떤 글을 지울지 주소창의 id 값(?id=번호)을 받아옴
$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

try {
    //해당 글에 첨부파일이 있다면 서버 내 물리 파일도 함께 지우기 위해 조회
    $f_sql = "SELECT file_name FROM posts WHERE id = ?";
    $f_stmt = $conn->prepare($f_sql);
    $f_stmt->execute([$id]);
    $post = $f_stmt->fetch(PDO::FETCH_ASSOC);

    if ($post) {
        // 실제 업로드 폴더에 파일이 존재하면 지움
        if (!empty($post['file_name'])) {
            $file_path = 'uploads/' . $post['file_name'];
            if (file_exists($file_path)) {
                unlink($file_path); // 리눅스 서버 내 물리 파일 삭제
            }
        }
    }

    //게시글 삭제 쿼리 실행
    $sql = "DELETE FROM posts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    // 삭제 완료 후 다시 메인 목록(index.php)으로 이동
    echo "<script>alert('게시글이 정상적으로 삭제되었습니다.'); location.href='index.php';</script>";
    exit;

} catch (PDOException $e) {
    die("게시글 삭제 처리 중 DB 에러 발생: " . $e->getMessage());
}
?>