<?php

//에러 발생 시 원인을 브라우저 화면에 즉시 노출
error_reporting(E_ALL);
ini_set('display_errors', '1');

//DB 접속을 위한 db.php 파일 로드
require_once 'db.php';

//수정 폼(POST 방식)을 거치지 않고 주소창으로 직접 들어오는 비정상 접근 차단
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("잘못된 접근입니다.");
}

//수정 폼에서 넘어온 데이터(수정할 글 번호, 새 제목, 새 내용)를 변수에 넣기
$id = $_POST['id'] ?? null;
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';

// id정보가 누락되었다면 작업을 더 진행하지 않고 중단
if (!$id) {
    die("필수 유효 정보가 누락되었습니다.");
}

try {
    // 파일 업로드에 에러가 없는가? (UPLOAD_ERR_OK)
    
    if (isset($_FILES['upfile']) && $_FILES['upfile']['error'] === UPLOAD_ERR_OK) {
        
        // 파일이 새로 들어왔을때 실행되는 구역
        $file_org_name = $_FILES['upfile']['name']; // 사용자가 올린 원래 파일명
        $file_tmp = $_FILES['upfile']['tmp_name'];   // 리눅스 임시 저장소 경로
        $file_name = time() . '_' . $file_org_name;  // 중복 방지용 시간 접두사를 붙인 가짜 파일명
        
        // uploads/ 폴더가 서버에 없으면 자동으로 생성
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // 임시 보관소에 있던 파일을 저장소(uploads/가짜파일명)로 이동 성공했을 때만 DB를 갱신
        if (move_uploaded_file($file_tmp, $upload_dir . $file_name)) {
            
            // WHERE id = ? :다른 글이 고쳐지지 않고 선택한 글만 정확히 조준(타겟팅)
            $sql = "UPDATE posts SET title = ?, content = ?, file_name = ?, file_org_name = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            
            //순서를 1:1로 매칭
            $stmt->execute([$title, $content, $file_name, $file_org_name, $id]);
        }
        
    } else {
        // 수정
        
        //제목과 내용 수정
        $sql = "UPDATE posts SET title = ?, content =? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        // 파일 정보 제외, 순서대로 실행
        $stmt->execute([$title, $content, $id]);
    }

    // 수정 작업이 끝났다면 사용자에게 고친 글의 상세보기 페이지(view.php?id=번호)를 줌
    header("Location: view.php?id=" . $id);
    exit; // 후속 연산 강제 차단

} catch (PDOException $e) {
    // 쿼리문 오류, 자료형 충돌 등 데이터베이스 내부 에러 발생 시 출력 문구
    die("데이터 수정 처리 중 에러 발생: " . $e->getMessage());
}
?>