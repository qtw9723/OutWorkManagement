<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
</head>

<body>
    <!-- 로그인 처리 -->
    <?php include "../../include/common/common.php";

    session_start();

    $id = $_POST['id'] ?? '';
    $pw = $_POST['pw'] ?? '';

    $d = get_member_data($id);
    if ($d && password_verify($pw, $d['PASSWORD'])) {
        // 로그인 성공
        $_SESSION['user_id'] = $id;
        $_SESSION['login_time'] = time();
        $_SESSION['user_name'] = $d['USER_NAME'];
        $_SESSION['user_position'] = $d['POSITION'];
        $_SESSION['emp_no'] = $d['EMP_NO'];

        // 로그인 성공 → 토큰 생성
        $token = bin2hex(random_bytes(32)); // 안전한 토큰 생성

        // DB에 토큰 저장 (동일 토큰이 있으면 갱신)
        $stmt = $conn->prepare("
                                INSERT INTO OW_LOGIN_TOKENS (user_id, token) 
                                VALUES (:uid, :token)
                                ON DUPLICATE KEY UPDATE token = :token, login_time = CURRENT_TIMESTAMP
                            ");
        $stmt->execute([
            ':uid' => $id,
            ':token' => $token
        ]);

        // 쿠키에 토큰 저장 (HttpOnly)
        setcookie("auto_login_token", $token, [
            'expires' => time() + 60 * 60 * 24 * 365 * 10, //10년유지
            'path' => '/',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    } else {
        // 로그인 실패
        echo "<script>alert('로그인 실패'); window.location.href = '/ow';</script>";
    }
    ?>

    <script>
        // <!-- 유저 화면으로 리다이렉션 -->
        alert('성공')
        window.location.href = "/ow/user/user.php";
    </script>
</body>

</html>