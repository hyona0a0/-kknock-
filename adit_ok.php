<?php
// /var/www/html/board/edit_ok.php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("잘못된 접근입니다.");
}

$user_id = $_SESSION['user_id'];
$id = $_POST['id'] ?? null;
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';

if (!$id) {
    die("유효 정보 누락.");
}

try {
    // 본인 글 확인 선행 검증 
    $auth_sql = "SELECT user_id, board_type FROM posts WHERE id = ?";
    $auth_stmt = $conn->prepare($auth_sql);
    $auth_stmt->execute([$id]);
    $origin_post = $auth_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$origin_post || $origin_post['user_id'] != $user_id) {
        die("본인 글만 수정 가동이 가능합니다.");
    }

    // 💡 분기 처리 1: 신규 교체 파일이 유입된 케이스
    if (isset($_FILES['upfile']) && $_FILES['upfile']['error'] === UPLOAD_ERR_OK) {
        $file_org_name = $_FILES['upfile']['name'];
        $file_tmp = $_FILES['upfile']['tmp_name'];
        $file_name = time() . '_' . $file_org_name;
        
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
        
        if (move_uploaded_file($file_tmp, $upload_dir . $file_name)) {
            $sql = "UPDATE posts SET title = ?, content = ?, file_name = ?, file_org_name = ? WHERE id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$title, $content, $file_name, $file_org_name, $id, $user_id]);
        }
    } else {
        // 💡 분기 처리 2: 완벽히 교정 완료된 순수 문자열 수정 구역 (물음표 3개 일치 확인)
        $sql = "UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$title, $content, $id, $user_id]);
    }

    header("Location: view.php?id=" . $id . "&board=" . $origin_post['board_type']);
    exit;

} catch (PDOException $e) {
    die("수정 실행 장애: " . $e->getMessage());
}
?>