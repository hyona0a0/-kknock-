<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("잘못된 데이터 서브밋 방식");
}

$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];

try {
    $sql = "UPDATE posts SET title = ?, content = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$title, $content, $id]);
    
    // 수정 후 확인을 위해 원본 글로 감
    header("Location: view.php?id=" . $id);
    exit;
} catch (PDOException $e) {
    die("수정 연산 실패: " . $e->getMessage());
}
?>  