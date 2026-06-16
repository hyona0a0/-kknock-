<?php
// /var/www/html/board/view.php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once 'db.php';

$id = $_GET['id'] ?? null;
$board_type = $_GET['board'] ?? 'free';

if (!$id) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

try {
    // 💡 JOIN을 전개하여 원본글 작성자의 닉네임과 고유 식별 user_id 정보를 실시간으로 일괄 동시 확보
    $sql = "SELECT p.*, u.nickname, u.username FROM posts p JOIN users u ON p.user_id = u.id WHERE p.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$post) {
        echo "<script>alert('존재하지 않는 글입니다.'); location.href='index.php';</script>";
        exit;
    }
    
    // 💡 댓글 정보 추출부도 동일하게 댓글 작성한 회원 닉네임 정보 결합 추출
    $c_sql = "SELECT c.*, u.nickname, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.id ASC";
    $c_stmt = $conn->prepare($c_sql);
    $c_stmt->execute([$id]);
    $comments = $c_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("상세보기 로딩 실패: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <style>
        body { font-family: sans-serif; margin: 30px; line-height: 1.6; background-color: #f8fafc; }
        .board-view { border: 1px solid #cbd5e1; padding: 20px; border-radius: 6px; background: white; max-width: 800px; margin: 0 auto; }
        .title { font-size: 16pt; font-weight: bold; border-bottom: 2px solid #0f172a; padding-bottom: 8px; color: #1e293b; }
        .meta { color: #64748b; font-size: 9pt; margin: 8px 0; }
        .content { min-height: 200px; padding: 15px 0; white-space: pre-wrap; border-bottom: 1px solid #e2e8f0; color: #334155; }
        .file-zone { background: #f1f5f9; padding: 10px; margin-top: 10px; border-radius: 4px; border: 1px dashed #cbd5e1; font-size: 10pt; }
        .btn-box { margin-top: 15px; text-align: right; max-width: 800px; margin-left: auto; margin-right: auto; }
        .btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; color: white; display: inline-block; font-size: 9.5pt; font-weight: bold;}
        .btn-edit { background: #16a34a; } .btn-delete { background: #dc2626; } .btn-list { background: #475569; }
        .comment-area { margin-top: 30px; background: #f1f5f9; padding: 20px; border-radius: 6px; max-width: 800px; margin-left: auto; margin-right: auto; box-sizing: border-box; }
        .comment-list { border-bottom: 1px solid #cbd5e1; padding: 12px 0; font-size: 9.5pt; }
        .comment-actions { margin-top: 5px; font-size: 8.5pt; }
        .comment-actions a { text-decoration: none; margin-right: 8px; cursor: pointer; }
        .edit-form { display: none; margin-top: 10px; } 
    </style>
</head>
<body>

    <div class="board-view">
        <div class="title"><?= htmlspecialchars($post['title']) ?></div>
        <div class="meta">작성자: <strong><?= htmlspecialchars($post['nickname']) ?></strong> | 작성일자: <?= $post['reg_date'] ?></div>
        <div class="content"><?= htmlspecialchars($post['content']) ?></div>
        
        <?php if (!empty($post['file_name'])): ?>
            <div class="file-zone">
                💾 첨부파일: <a href="test.php?id=<?= $post['id'] ?>"><strong><?= htmlspecialchars($post['file_org_name']) ?></strong></a>
            </div>
        <?php endif; ?>
    </div>

    <div class="btn-box">
        <?php if ($_SESSION['user_id'] == $post['user_id']): ?>
            <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-edit">수정</a>
            <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-delete" onclick="return confirm('정말 삭제하시겠습니까?');">삭제</a>
        <?php endif; ?>
        <a href="index.php?board=<?= $board_type ?>" class="btn btn-list">목록으로</a>
    </div>

    <div class="comment-area">
        <h3>댓글 리스트 (<?= count($comments) ?>)</h3>
        
        <?php foreach ($comments as $com): ?>
            <div class="comment-list" id="comment-box-<?= $com['id'] ?>">
                <p style="margin:0; font-weight: bold; font-size:9pt; color:#1e293b;"><?= htmlspecialchars($com['nickname']) ?></p>
                <p class="comment-text" style="margin:3px 0 0 0; color:#334155;"><?= nl2br(htmlspecialchars($com['content'])) ?></p>
                
                <form action="comment.php" method="POST" class="edit-form" id="edit-form-<?= $com['id'] ?>">
                    <input type="hidden" name="mode" value="update">
                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                    <input type="hidden" name="comment_id" value="<?= $com['id'] ?>">
                    <textarea name="content" style="width:100%; height:50px; padding:6px; border:1px solid #cbd5e1; border-radius:4px; box-sizing: border-box;" required><?= htmlspecialchars($com['content']) ?></textarea>
                    <button type="submit" style="margin-top:5px; padding:4px 8px; background:#16a34a; color:white; border:none; border-radius:4px; cursor:pointer; font-size:8.5pt;">수정완료</button>
                    <button type="button" onclick="toggleEdit(<?= $com['id'] ?>)" style="margin-top:5px; padding:4px 8px; background:#64748b; color:white; border:none; border-radius:4px; cursor:pointer; font-size:8.5pt;">취소</button>
                </form>

                <div class="comment-actions">
                    <small style="color:#64748b;"><?= $com['reg_date'] ?></small> 
                    
                    <?php if($_SESSION['user_id'] == $com['user_id']): ?>
                        | <a onclick="toggleEdit(<?= $com['id'] ?>)" style="color:#2563eb;">[수정]</a>
                        <a href="comment.php?mode=delete&comment_id=<?= $com['id'] ?>&post_id=<?= $post['id'] ?>" style="color:#ef4444;" onclick="return confirm('이 댓글을 삭제할까요?');">[삭제]</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <form action="comment.php" method="POST" style="margin-top:15px;">
            <input type="hidden" name="mode" value="write">
            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
            <textarea name="content" style="width:100%; height:60px; padding:6px; border:1px solid #cbd5e1; border-radius:4px; box-sizing: border-box;" placeholder="댓글 내용을 적어주세요." required></textarea>
            <button type="submit" style="margin-top:5px; padding:6px 12px; background:#0f172a; color:white; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">댓글 등록</button>
        </form>
    </div>

    <script>
    function toggleEdit(commentId) {
        const textElement = document.querySelector(`#comment-box-${commentId} .comment-text`);
        const formElement = document.getElementById(`edit-form-${commentId}`);
        if (formElement.style.display === 'none' || formElement.style.display === '') {
            textElement.style.display = 'none';
            formElement.style.display = 'block';
        } else {
            textElement.style.display = 'block';
            formElement.style.display = 'none';
        }
    }
    </script>
</body>
</html>