<?php

// DB 연결 파일을 불러오기
require_once 'db.php';

try {
    // posts 테이블의 모든 데이터를 가져옴, id를 기준으로 내림차순(DESC) > 최신글 위로
    $sql = "SELECT * FROM posts ORDER BY id DESC";
    
    //쿼리문을 안전하게 보낼 수 있도록 준비
    $stmt = $conn->prepare($sql);
    
    //MySQL에서 쿼리문 실행
    $stmt->execute();
    
    //'연관 배열(컬럼명이 키값인 묶음)' 형태로 $posts 변수에 저장
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // DB 조회 중에 에러가 나면 앱 중단
    die("조회 실패: " . $e->getMessage());
}

//전체 게시글의 총 개수
$total_posts = count($posts); 
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>게시판</title>
    <style>
        body { font-family: sans-serif; margin: 30px; background-color: #fff; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; }
        th { background-color: #f1f5f9; }
        .btn { padding: 6px 12px; background: #2563eb; color: white; text-decoration: none; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    <h2>게시판</h2>
    
    <div style="margin-bottom: 15px;">
        <a href="write.php" class="btn">게시글 작성</a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">번호</th>
                <th>제목</th>
                <th style="width: 15%;">파일</th>
                <th style="width: 25%;">작성일</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($posts)): ?>
                <tr><td colspan="4" style="text-align: center;">등록된 글이 없습니다.</td></tr>
            <?php else: ?>
                
                <?php 

                $i = 0; 
                
                //DB에서 가져온 글 뭉치($posts)에서 한 줄($post)씩 끝날때까지
                foreach ($posts as $post): 
                    
                      //(전체 글 개수 - 현재까지 루프를 돌린 횟수)
                    
                    $display_num = $total_posts - $i; 
                ?>
                    <tr>
                        <td><?= $display_num ?></td>
                        
                        <td><a href="view.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></td>
                        
                        <td><?= $post['file_org_name'] ? '💾' : '-' ?></td>
                        
                        <td><?= $post['reg_date'] ?></td>
                    </tr>
                <?php 
                    $i++; // 한 바퀴 돈 후 카운트 + 1
                endforeach; 
                ?>

            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>