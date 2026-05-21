<?php

// 데이터베이스 접속 환경 설정 변수 정의
$host = "localhost";      // 데이터베이스 서버가 위치한 주소 (내 컴퓨터 == localhost)
$user = "root";           // MySQL 데이터베이스의 최고 관리자 계정 아이디
$pass = "";     // MySQL 비밀번호
$db_name = "study_board"; // 게시판 데이터베이스 이름

// 실제 DB 접속
try {

    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $user, $pass); 
    //접속주소, DB이름등을 인자값에게 넘겨줌, 한글이 깨지지 않게 utf8mb4로 설정
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // 에러가 났을때 보여주게 설정

} catch (PDOException $e) {

    die("DB 연결 실패: " . $e->getMessage());
    // 접속이 실패하면 에러의 원인을 화면에 띄우기
}
?>