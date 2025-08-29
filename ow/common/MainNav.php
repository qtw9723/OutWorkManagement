<link href="../css/sb-admin-2.min.css" rel="stylesheet">
<link href="../css/topNav.css" rel="stylesheet">
<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link
    href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
    rel="stylesheet">


<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow" style="height: 5rem;">

    <!-- Topbar Navbar -->
    <img src="../images/logo_blue.png" alt="로고"
        class="me-auto"
        style="transform: scale(1.3); margin-left: 2%;">
    <span id="top-nav-title">외근 일정 등록</span>
    <ul class="navbar-nav ml-auto">

        <div class="topbar-divider d-none d-sm-block"></div>
        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-lg-inline text-gray-600 small" style="font-family: Paperlogy-8ExtraBold;"><?php echo $_SESSION["user_name"]." ".$_SESSION["user_position"]?></span>
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#infoModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    개인정보수정
                </a>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>

            <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="logoutModalLabel">로그아웃 확인</h5>
                            <button class="close" type="button" data-dismiss="modal" aria-label="닫기">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            정말 로그아웃 하시겠습니까?
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" type="button" data-dismiss="modal">취소</button>
                            <a class="btn btn-primary" href="/ow/user/logout.php">로그아웃</a>
                        </div>

                    </div>
                </div>
            </div>

        </li>

    </ul>

</nav>


<script src="../js/sb-admin-2.js"></script>
<script src="../js/sb-admin-2.min.js"></script>
<!-- Bootstrap core JavaScript-->
<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.bundle.min.js"></script>
<!-- <script src="js/mainNav.js"></script> -->
<!-- End of Topbar -->