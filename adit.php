<?php
// /var/www/html/board/edit.php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

try {
    $sql = "SELECT * FROM posts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        echo "<script>alert('존재하지 않는 게시글입니다.'); location.href='index.php';</script>";
        exit;
    }

    // 💡 방어선: 타인의 수정 폼 진입 차단
    if ($_SESSION['user_id'] != $post['user_id']) {
        echo "<script>alert('수정 권한이 없습니다.'); history.back();</script>";
        exit;
    }
} catch (PDOException $e) {
    die("수정 로딩 에러: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>게시글 수정</title>
    <style>
        body { font-family: sans-serif; margin: 30px; background-color: #f8fafc; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #334155; }
        input[type="text"], textarea { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 150px; }
        .btn { padding: 8px 16px; background: #16a34a; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 10pt; font-weight:bold; }
        .btn-cancel { background: #64748b; margin-left: 10px; text-decoration: none; padding: 8px 16px; color: white; border-radius: 4px; display: inline-block; font-size: 10pt; }
        .current-file { font-size: 9pt; color: #64748b; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>게시글 수정하기</h2>
        <form action="edit_ok.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $post['id'] ?>">

            <div class="form-group">
                <label>제목</label>
                <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>내용</label>
                <textarea name="content" required><?= htmlspecialchars($post['content']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label>파일 변경 (새 파일 업로드 시 기존 파일은 자동 교체됩니다)</label>
                <input type="file" name="upfile">
                <?php if (!empty($post['file_org_name'])): ?>
                    <div class="current-file">📁 현재 파일: <?= htmlspecialchars($post['file_org_name']) ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn">수정 완료</button>
            <a href="view.php?id=<?= $post['id'] ?>&board=<?= $post['board_type'] ?>" class="btn-cancel">취소</a>
        </form>
    </div>
</body>
</html>