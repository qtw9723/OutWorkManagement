<?php
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    $http_url = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header("Location: $http_url", true, 301);
    exit;
}

$host = $_SERVER['HTTP_HOST'];

if ($host === 'daeyeong.co.kr' || $host === 'www.daeyeong.co.kr') {
    header("Location: http://www.bluenix.com" . $_SERVER['REQUEST_URI'], true, 301);
    exit;
}

@session_start();

//header ("Cache-Control:no-cache, must-revalidate");
//header("Content-Type: text/html; charset=utf-8");

// 자바스크립트에서 go(-1) 함수를 쓰면 폼값이 사라질때 해당 폼의 상단에 사용하면
// 캐쉬의 내용을 가져옴. 완전한지는 검증되지 않음
header('Content-Type: text/html; charset=utf-8');
$gmnow = gmdate('D, d M Y H:i:s') . ' GMT';
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT'); //지난시간으로 설정
header('Last-Modified: ' . $gmnow);
header('Cache-Control: no-store, no-cache, must-revalidate'); // HTTP/1.1
header('Cache-Control: pre-check=0, post-check=0, max-age=0'); // HTTP/1.1
header('Pragma: no-cache'); // HTTP/1.0

error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors", 1);

if($gh_path){
	$gh['path'] = $gh_path; 
}else{
	$gh['path'] = "../.."; 
}


@extract($_GET);
@extract($_POST);
@extract($_REQUEST);

include_once("function.php");
include_once("config.php");
include_once('dbopen.class.php');
//include_once("visit_insert.inc.php"); //방문자 디비
$conn = new CONN(); //DB 연결 객체 생성
include_once("query.php");
?>
