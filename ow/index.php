<!DOCTYPE html>

<?php
session_start();
if (isset($_SESSION['user_id'])) {
  echo "<script>
            window.location.href = '/ow/user/user.php';
          </script>";
  exit;
}
include "../include/common/common.php";
if (isset($_COOKIE['auto_login_token'])) {
  $token = $_COOKIE['auto_login_token'];
  $stmt = $conn->prepare("SELECT user_id FROM OW_LOGIN_TOKENS WHERE token = :token");
  $stmt->execute([':token' => $token]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user) {
    // DB에서 사용자 정보 가져오기
    $stmt = $conn->prepare("SELECT USER_NAME, POSITION, EMP_NO FROM OW_USERS WHERE user_id = :id");
    $stmt->execute([':id' => $user['user_id']]);
    $d = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($d) { // 안전하게 체크
      $_SESSION['user_id'] = $user['user_id'];
      $_SESSION['login_time'] = time();
      $_SESSION['user_name'] = $d['USER_NAME'];
      $_SESSION['user_position'] = $d['POSITION'];
      $_SESSION['emp_no'] = $d['EMP_NO'];

      echo "<script>window.location.href = '/ow/user/user.php';</script>";
      exit;
    } else {
      // 사용자 정보가 없으면 토큰 삭제
      setcookie('auto_login_token', '', time() - 3600, '/');
    }
  }
}
?>
<html>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="utf-8">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js"></script>
  <link href="css/style.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <!-- 폰트 -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR&display=swap" rel="stylesheet" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jua&display=swap" rel="stylesheet">
  <!-- 템플릿 -->
  <link href="css/login.css" rel="stylesheet" />
  <title>블루닉스 외근 일정 등록</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">





</head>

<body>



  <div class="container" style="display: flex; justify-content: center;">
    <div class="login-content" style="justify-content: center;scale: 130%;">
      <form action="user/login.php" method="post">
        <h2 class="title">로그인</h2>
        <div class="input-div one">
          <div class="i">
            <i class="fas fa-user"></i>
          </div>
          <div class="div">
            <h5>Username</h5>
            <input type="text" class="input" name="id" id="user_id" style="text-transform: lowercase;" oninput="this.value = this.value.toLowerCase()" required>
          </div>
        </div>
        <span id="msg" style="color:red; display:none;">아이디는 영어와 숫자만 입력해주세요.</span>
        <div class="input-div pass">
          <div class="i">
            <i class="fas fa-lock"></i>
          </div>
          <div class="div">
            <h5>Password</h5>
            <input type="password" class="input" name="pw" style="text-transform: lowercase;" oninput="this.value = this.value.toLowerCase()" required>
          </div>
        </div>
        <input type="submit" class="btn_" value="Login">
      </form>
    </div>
  </div>



  <!-- 템플릿 -->
  <script src="https://kit.fontawesome.com/a81368914c.js"></script>
  <script src="js/login.js"></script>
  <script src="js/sb-admin-2.js"></script>
</body>

</html>