<?php       
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once 'db.php';

$mode = $_REQUEST['mode'] ?? '';
$post_id = $_REQUEST['post_id'] ?? null;

if (!$post_id) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

try {
    //댓글 작성 모드 (POST)

    if ($mode === 'write') {
        $content = $_POST['content'] ?? '';
        if (trim($content) === '') {
            echo "<script>alert('댓글 내용을 입력해주세요.'); history.back();</script>";
            exit;
        }

        $sql = "INSERT INTO comments (post_id, content) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$post_id, $content]);

        header("Location: view.php?id=" . $post_id);
        exit;
    } 
    

    //댓글 수정 모드 (POST)

    elseif ($mode === 'update') {
        $comment_id = $_POST['comment_id'] ?? null;
        $content = $_POST['content'] ?? '';

        if (!$comment_id || trim($content) === '') {
            echo "<script>alert('필수 입력 정보가 누락되었습니다.'); history.back();</script>";
            exit;
        }

        // 댓글 수정 쿼리
        $sql = "UPDATE comments SET content = ? WHERE id = ? AND post_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$content, $comment_id, $post_id]);

        header("Location: view.php?id=" . $post_id);
        exit;
    }
    
   
    //댓글 삭제 모드 (GET)

    elseif ($mode === 'delete') {
        $comment_id = $_GET['comment_id'] ?? null;
        if (!$comment_id) {
            echo "<script>alert('삭제할 댓글 정보가 없습니다.'); history.back();</script>";
            exit;
        }

        $sql = "DELETE FROM comments WHERE id = ? AND post_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$comment_id, $post_id]);

        header("Location: view.php?id=" . $post_id);
        exit;
    } 
    
    else {
        echo "<script>alert('올바른 요청이 아닙니다.'); location.href='index.php';</script>";
        exit;
    }

} catch (PDOException $e) {
    die("댓글 처리 중 DB 연산 에러 발생: " . $e->getMessage());
}
?>