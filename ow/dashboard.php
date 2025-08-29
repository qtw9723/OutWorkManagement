<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/main.js"></script>
  <script src="js/dashboard.js"></script>
  <!-- 부트스트랩 -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <!-- 데이트 피커 -->
  <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  <!-- 폰트 -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR&display=swap" rel="stylesheet" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jua&display=swap" rel="stylesheet">
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link
    href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
    rel="stylesheet">

  <!-- 템플릿 -->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">
  <link href="css/dashboard.css" rel="stylesheet" />



</head>

<body id="page-top">
  <!-- Page Wrapper -->
  <div id="wrapper">



    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
          <!-- 로고 -->
          <div class="col-auto">
          </div>
          <span id="top-nav-title" style="margin-left: 3%;">국내영업팀 외근 현황</span>
          <div id="currentTime" style="font-size: 2rem; margin-left: auto;margin-right: 2%;"></div>
          <!-- <img src="images/logo_blue.png" alt="로고" style="transform: scale(1.3); margin-left: auto;margin-right: 2%;"> -->
        </nav>
        <!-- End of Topbar -->

        <div class="d-flex" style="height: 90vh;">

          <!-- 왼쪽 메인 영역 (carousel) -->
          <div style="flex: 1; overflow: hidden;margin-top: 1rem;height: 99%;">
            <?php include 'dashboard/DashboardEvent.php'; ?>
          </div>


        </div>

      </div>
    </div>
    <!-- 컨테이너 플루이드 끝 -->

  </div>
  </div>

  </div>
  <!-- 래퍼 끝 -->

  <div class="hidden">
    <a target="_blank" href="https://icons8.com/icon/107049/test-account">테스트 계정</a> 작가: <a target="_blank" href="https://icons8.com">Icons8</a>
    <a href="https://www.flaticon.com/free-icons/work-experiences" title="work experiences icons">Work experiences icons created by Taufik Ramadhan - Flaticon</a>
  </div>
</body>

</html>