<?php

// 에러를 화면에 보이게 함
오류_보고_설정: {
    error_reporting(E_ALL); // 모든 종류의 에러와 경고를 감지
    ini_set('display_errors', '1'); // 감지한 에러를 웹 브라우저 화면에 표시
}
     
//db.php를 로드
require_once 'db.php';

//비정상적인 접근을 시도했는지 확인
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("정상적인 접근이 아닙니다. 폼을 통해서 전송해 주세요.");
}

//사용자가 입력해서 보낸 제목과 내용을 변수에 담기
// ?? '' (Null Coalescing Operator): 값이 안 넘어와서 비어있을시, 에러를 내지 말고 빈 글자('')로 세팅
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';

// DB에 최종적으로 저장할 파일명 변수들을 null로 초기화합니다.
$file_name = null;     // 서버에 난수화되어 저장될 가짜 이름
$file_org_name = null; // 사용자가 올린 원래 이름

/*
 - isset($_FILES['upfile']) : write.php의 file 타입 input 창에서 보낸 파일 뭉치가 존재하는지 확인
 - $_FILES['upfile']['error'] === UPLOAD_ERR_OK : 파일이 서버 임시 디렉토리에 정상적으로 배달 완료(에러가 없는지) 되었는지 확인
*/
if (isset($_FILES['upfile']) && $_FILES['upfile']['error'] === UPLOAD_ERR_OK) {
    
    //사용자가 컴퓨터에서 올린 원래 파일명 
    $file_org_name = $_FILES['upfile']['name'];
    
    //리눅스 서버가 파일을 임시로 받은 임시 파일명
    $file_tmp = $_FILES['upfile']['tmp_name'];
    
    //현재 시간(초 단위 타임스탬프 숫자)과 원래 이름을 언더바(_)로 연결하여 가짜 이름을 만듦
    $file_name = time() . '_' . $file_org_name;
    
    //파일을 보관할 실제 물리 폴더 경로 지정
    $upload_dir = 'uploads/';
    
    //uploads/ 라는 폴더가 서버에 없다면, mkdir 명령어로 폴더를 자동으로 새로 생성
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    //$file_tmp에 있던 파일을,0 폴더 안에 난수화된 새 이름으로 이동
    move_uploaded_file($file_tmp, $upload_dir . $file_name);
}


try {
    // VALUES (?, ?, ?, ?) : 데이터를 직접 넣지 않고 안전한 도면(SQL)을 작성합니다.
    $sql = "INSERT INTO posts (title, content, file_name, file_org_name) VALUES (?, ?, ?, ?)";
    
    // MySQL에 먼저 보내서 컴파일(준비) 시킴
    $stmt = $conn->prepare($sql);
    
    // execute(): 준비된 자리에 실제 사용자의 입력값들을 순서대로 매칭하여 안전하게 넣고 실행
    $stmt->execute([$title, $content, $file_name, $file_org_name]);
    
    //저장 작업이 끝난후, 사용자를 메인 목록 화면(index.php)으로 돌려보냄
    header("Location: index.php");
    exit; // 페이지 이동 후 뒤의 코드가 불필요하게 실행되는 것을 방지하기 위해 프로세스 강제 종료

} catch (PDOException $e) {
    // 데이터 베이스에 오류가 날 시 에러 문구
    die("데이터베이스 최종 저장 단계 에러: " . $e->getMessage());
}
?>