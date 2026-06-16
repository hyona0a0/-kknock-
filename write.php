<?php require_once 'db.php'; if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; } 
$board_type = $_GET['board'] ?? 'free';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>게시글 작성</title>
    <style>
        body { font-family: sans-serif; margin: 30px; background-color: #f8fafc; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 150px; }
        .btn { padding: 8px 16px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight:bold;}
        .btn-cancel { background: #64748b; margin-left: 10px; text-decoration: none; padding: 8px 16px; color: white; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <h2>새 게시글 작성 (카테고리: <?= $board_type === 'free' ? '자유게시판' : '기술게시판' ?>)</h2>
        <form action="write_ok.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="board_type" value="<?= $board_type ?>">
            <div class="form-group">
                <label>제목</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>내용</label>
                <textarea name="content" required></textarea>
            </div>
            <div class="form-group">
                <label>파일 첨부</label>
                <input type="file" name="upfile">
            </div>
            <button type="submit" class="btn">저장하기</button>
            <a href="index.php?board=<?= $board_type ?>" class="btn-cancel">취소</a>
        </form>
    </div>
</body>
</html>