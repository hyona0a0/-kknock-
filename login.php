<?php
// /var/www/html/board/login.php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 💡 아이디 검증 및 암호 일치성 확인
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nickname'] = $user['nickname'];

            header("Location: index.php");
            exit;
        } else {
            echo "<script>alert('아이디 또는 비밀번호가 틀렸습니다.'); history.back();</script>";
            exit;
        }
    } catch (PDOException $e) {
        die("로그인 처리 중 에러: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>로그인</title>
    <style>
        body { font-family: sans-serif; background-color: #f8fafc; margin: 50px; }
        .box { max-width: 400px; margin: 0 auto; background: white; padding: 25px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        .btn { width: 100%; padding: 10px; background: #0f172a; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .link { text-align: center; margin-top: 15px; font-size: 10pt; }
    </style>
</head>
<body>
    <div class="box">
        <h2>로그인</h2>
        <form action="login.php" method="POST">
            <div class="form-group"><label>아이디</label><input type="text" name="username" required></div>
            <div class="form-group"><label>비밀번호</label><input type="password" name="password" required></div>
            <button type="submit" class="btn">로그인</button>
        </form>
        <div class="link"><a href="register.php">처음이신가요? 회원가입하기</a></div>
    </div>
</body>
</html>