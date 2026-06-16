<?php
// /var/www/html/board/register.php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $nickname = trim($_POST['nickname'] ?? '');

    if (!$username || !$password || !$nickname) {
        echo "<script>alert('모든 필드를 입력해주세요.'); history.back();</script>";
        exit;
    }

    try {
        // 아이디 중복 체크
        $chk_sql = "SELECT id FROM users WHERE username = ?";
        $chk_stmt = $conn->prepare($chk_sql);
        $chk_stmt->execute([$username]);
        if ($chk_stmt->fetch()) {
            echo "<script>alert('이미 존재하는 아이디입니다.'); history.back();</script>";
            exit;
        }

        // 💡 암호 크래킹 방어용 비밀번호 해싱
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password, nickname) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$username, $hashed_password, $nickname]);

        echo "<script>alert('회원가입이 완료되었습니다! 로그인해주세요.'); location.href='login.php';</script>";
        exit;
    } catch (PDOException $e) {
        die("회원가입 중 에러 발생: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원가입</title>
    <style>
        body { font-family: sans-serif; background-color: #f8fafc; margin: 50px; }
        .box { max-width: 400px; margin: 0 auto; background: white; padding: 25px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        .btn { width: 100%; padding: 10px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .link { text-align: center; margin-top: 15px; font-size: 10pt; }
    </style>
</head>
<body>
    <div class="box">
        <h2>회원가입</h2>
        <form action="register.php" method="POST">
            <div class="form-group"><label>아이디</label><input type="text" name="username" required></div>
            <div class="form-group"><label>비밀번호</label><input type="password" name="password" required></div>
            <div class="form-group"><label>닉네임</label><input type="text" name="nickname" required></div>
            <button type="submit" class="btn">가입하기</button>
        </form>
        <div class="link"><a href="login.php">이미 계정이 있으신가요? 로그인</a></div>
    </div>
</body>
</html>