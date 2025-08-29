<?php 
session_start();
session_unset();   // 모든 세션 변수 삭제
session_destroy(); // 세션 종료
setcookie('auto_login_token', '', time() - 3600, '/');
echo "<script> window.location.href = '/ow';</script>";
  ?>