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
        .btn { padding: 8px 16px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-cancel { background: #64748b; margin-left: 10px; text-decoration: none; padding: 8px 16px; color: white; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <h2>새 게시글 작성</h2>
        
        /*
         action="write_ok.php" : [저장하기] 버튼을 누르면 데이터들을 write_ok.php로 보냄
         method="POST" : 데이터를 주소창에 노출하지 않고, HTTP 본문(Body) 넣어, 대용량으로 안전하게 보내는 전송 방식
         enctype="multipart/form-data" :  파일 업로드 설정 
         */
         
        <form action="write_ok.php" method="POST" enctype="multipart/form-data">
            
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
            
            <a href="index.php" class="btn-cancel">취소</a>
        </form>
    </div>
</body>
</html>