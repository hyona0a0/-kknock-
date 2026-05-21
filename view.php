<?php

//에러 발생 시 화면에 노출
error_reporting(E_ALL);
ini_set('display_errors', '1');

//DB 연결
require_once 'db.php';

//주소창 검사: index.php에서 보낸 글 번호 파악
$id = $_GET['id'] ?? null;
if (!$id) {
    //주소창에 id값 없이 view.php만 들어오면 경고창을 띄움
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

try {
    //id에 매칭되는 게시글 하나 선택
    $sql = "SELECT * FROM posts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC); //한줄만 가져오므로 fetch 사용
    
    // 방어 코드: 주소창에 없는 번호를 입력해 들어왔을 때의 처리
    if (!$post) {
        echo "<script>alert('삭제되었거나 존재하지 않는 글입니다.'); location.href='index.php';</script>";
        exit;
    }
    
    //게시글 번호($id)가 적혀있는 댓글만 사져옴
    // ORDER BY id ASC :먼저 쓴 댓글이 위로 오도록 오름차순(ASC) 정렬
    $c_sql = "SELECT * FROM comments WHERE post_id = ? ORDER BY id ASC";
    $c_stmt = $conn->prepare($c_sql);
    $c_stmt->execute([$id]);
    $comments = $c_stmt->fetchAll(PDO::FETCH_ASSOC); // 여러 댓글 뭉치를 가져오므로 fetchAll 사용

} catch (PDOException $e) {
    die("상세보기 로딩 중 DB 연산 장애 발생: " . $e->getMessage());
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
        .btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; color: white; display: inline-block; font-size: 9.5pt; }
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
        <div class="meta">작성일자: <?= $post['reg_date'] ?></div>
        <div class="content"><?= htmlspecialchars($post['content']) ?></div>
        
        <?php if (!empty($post['file_name'])): ?>
            <div class="file-zone">
                💾 첨부파일: <a href="test.php?id=<?= $post['id'] ?>"><strong><?= htmlspecialchars($post['file_org_name']) ?></strong></a>
            </div>
        <?php endif; ?>
    </div>

    <div class="btn-box">
        <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-edit">수정</a>
        <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-delete" onclick="return confirm('정말 삭제하시겠습니까?');">삭제</a>
        <a href="index.php" class="btn btn-list">목록으로</a>
    </div>

    <div class="comment-area">
        <h3>댓글 리스트 (<?= count($comments) ?>)</h3>
        
        <?php foreach ($comments as $com): ?>
            <div class="comment-list" id="comment-box-<?= $com['id'] ?>">
                
                <p class="comment-text" style="margin:0; color:#334155;"><?= nl2br(htmlspecialchars($com['content'])) ?></p>
                
                <form action="comment.php" method="POST" class="edit-form" id="edit-form-<?= $com['id'] ?>">
                    <input type="hidden" name="mode" value="update">
                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                    <input type="hidden" name="comment_id" value="<?= $com['id'] ?>">
                    
                    <textarea name="content" style="width:100%; height:50px; padding:6px; border:1px solid #cbd5e1; border-radius:4px; box-sizing: border-box;" required><?= htmlspecialchars($com['content']) ?></textarea>
                    <button type="submit" style="margin-top:5px; padding:4px 8px; background:#16a34a; color:white; border:none; border-radius:4px; cursor:pointer; font-size:8.5pt;">수정완료</button>
                    <button type="button" onclick="toggleEdit(<?= $com['id'] ?>)" style="margin-top:5px; padding:4px 8px; background:#64748b; color:white; border:none; border-radius:4px; cursor:pointer; font-size:8.5pt;">취소</button>
                </form>

                <div class="comment-actions">
                    <small style="color:#64748b;"><?= $com['reg_date'] ?></small> |
                    <a onclick="toggleEdit(<?= $com['id'] ?>)" style="color:#2563eb;">[수정]</a>
                    <a href="comment.php?mode=delete&comment_id=<?= $com['id'] ?>&post_id=<?= $post['id'] ?>" style="color:#ef4444;" onclick="return confirm('이 댓글을 삭제할까요?');">[삭제]</a>
                </div>
            </div>
        <?php endforeach; ?>

        <form action="comment.php" method="POST" style="margin-top:15px;">
            <input type="hidden" name="mode" value="write">
            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
            
            <textarea name="content" style="width:100%; height:60px; padding:6px; border:1px solid #cbd5e1; border-radius:4px; box-sizing: border-box;" placeholder="댓글 내용을 적어주세요." required></textarea>
            <button type="submit" style="margin-top:5px; padding:6px 12px; background:#0f172a; color:white; border:none; border-radius:4px; cursor:pointer;">댓글 등록</button>
        </form>
    </div>

    <script>
    function toggleEdit(commentId) {
        //일반 상태인 댓글 글자 p 태그를 타겟팅하여 변수에 할당
        const textElement = document.querySelector(`#comment-box-${commentId} .comment-text`);
        //숨겨져 있던 수정용 form 태그를 타겟팅하여 변수에 할당
        const formElement = document.getElementById(`edit-form-${commentId}`);
        
        // 만약 현재 수정 폼이 숨겨져 있는 상태라면
        if (formElement.style.display === 'none' || formElement.style.display === '') {
            textElement.style.display = 'none';   // 일반 글자 p 태그를 화면에서 지워 숨김
            formElement.style.display = 'block';  // 숨겨져 있던 수정 폼을 표시
        } else {
            // 수정 폼이 열려있는 상태에서 한 번 더 눌렀다면
            textElement.style.display = 'block';  // 글자 p 태그를 다시 정상적으로 노출
            formElement.style.display = 'none';   // 열려있던 수정 폼을 숨김
        }
    }
    </script>
</body>
</html>