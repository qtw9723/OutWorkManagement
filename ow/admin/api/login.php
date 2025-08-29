<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
</head>

<body>
    <!-- 로그인 처리 -->
    <?php include "../../../include/common/common.php";

    session_start();

    $id = $_POST['id'] ?? '';
    $pw = $_POST['pw'] ?? '';

    $d = get_admin_data($id);
    if ($d && password_verify($pw, $d['password'])) {
        // 로그인 성공
        $_SESSION['admin_id'] = $id;
        $_SESSION['admin_name'] = $d['admin_name'];
    } else {
        // 로그인 실패
        echo "<script>alert('로그인 실패'); window.location.href = '/ow/admin';</script>";
    }
    ?>

    <script>
        // <!-- 관리자 화면으로 리다이렉션 -->
        alert('성공')
        window.location.href = "/ow/admin/admin";
    </script>
</body>

</html>