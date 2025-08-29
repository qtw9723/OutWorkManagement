<?php
// .env 파일 경로
$envPath = $_SERVER['DOCUMENT_ROOT'] . '/ow/ini/db_con.env';

// .env 파일이 존재하면 읽어서 환경변수 등록
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (strpos($line, '#') === 0) continue; // 주석 무시
        if (strpos($line, '=') === false) continue; // = 없는 줄 무시

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        putenv("$name=$value");
    }
}

// DB 연결 함수
function getDbConnection() {
    $user = getenv('DB_USER');
    $pass = getenv('DB_PASS');
    $connStr = getenv('DB_CONN');

    $conn = oci_connect($user, $pass, $connStr,'AL32UTF8');

    if (!$conn) {
        $e = oci_error();
        throw new Exception('DB 연결 실패: ' . $e['message']);
    }
    return $conn;
}
?>