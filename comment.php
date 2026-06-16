<?php
// /var/www/html/board/comment.php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("로그인이 필요한 서비스입니다.");
}

$user_id = $_SESSION['user_id'];
$mode = $_REQUEST['mode'] ?? '';
$post_id = $_REQUEST['post_id'] ?? null;

if (!$post_id) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

try {
    // 1. 댓글 신규 작성 기능
    if ($mode === 'write') {
        $content = $_POST['content'] ?? '';
        if (trim($content) === '') {
            echo "<script>alert('댓글 내용을 입력해주세요.'); history.back();</script>";
            exit;
        }

        $sql = "INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$post_id, $user_id, $content]);

        header("Location: view.php?id=" . $post_id);
        exit;
    } 

    // 2. 댓글 수정 기능 (소유주 강제 제한 조치 포함)
    elseif ($mode === 'update') {
        $comment_id = $_POST['comment_id'] ?? null;
        $content = $_POST['content'] ?? '';

        if (!$comment_id || trim($content) === '') {
            echo "<script>alert('필수 입력 정보가 누락되었습니다.'); history.back();</script>";
            exit;
        }

        // 💡 WHERE 구절에 user_id를 묶음으로써 해커가 타인 댓글 번호 스나이핑 수정하는 것을 서버에서 물리 차단
        $sql = "UPDATE comments SET content = ? WHERE id = ? AND post_id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$content, $comment_id, $post_id, $user_id]);

        header("Location: view.php?id=" . $post_id);
        exit;
    }
    
    // 3. 댓글 삭제 기능 (소유주 강제 제한 조치 포함)
    elseif ($mode === 'delete') {
        $comment_id = $_GET['comment_id'] ?? null;
        if (!$comment_id) {
            echo "<script>alert('삭제할 댓글 정보가 없습니다.'); history.back();</script>";
            exit;
        }

        // 💡 소유주 본인 계정만 삭제가 트리거 되도록 WHERE 절 제약 확보
        $sql = "DELETE FROM comments WHERE id = ? AND post_id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$comment_id, $post_id, $user_id]);

        header("Location: view.php?id=" . $post_id);
        exit;
    } 
    
    else {
        echo "<script>alert('올바른 요청이 아닙니다.'); location.href='index.php';</script>";
        exit;
    }

} catch (PDOException $e) {
    die("댓글 연산 장애 발생: " . $e->getMessage());
}
?>