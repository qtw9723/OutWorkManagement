<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">



</head>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>
            alert('로그인 후 이용해주세요.');
            window.location.href = '/ow';
          </script>";
    exit;
}
?>

<body>
    <?php include __DIR__ . '/../common/MainNav.php'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js"></script>
    <link href="../css/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
    <!-- 템플릿 -->
    <link href="../css/user.css" rel="stylesheet" />

    <div class="d-flex justify-content-center align-items-center" style="padding-bottom: 20px;">
        <form class="row gx-3 gy-2 align-items-center" style="max-width: 900px;width: 80%; margin-top: 25px;" action="insert_schedule.php" id="mainForm">
            <div class="col-md-12 col-12">
                <label style="transform: scale(1.5);">
                    <input type="radio" name="type" value="1" checked>
                    외근
                </label>
                <label style="transform: scale(1.5);margin-left: 1.5rem;">
                    <input type="radio" name="type" value="2">
                    출장
                </label>
            </div>
            <!-- 외근기간 -->
            <div class="col-md-12 col-12">
                <div class="row">
                    <!-- 시작 시간 -->
                    <div class="col-md-5 col-12 mb-3">
                        <label for="start_time">시작일시</label>
                        <input type="datetime-local" id="start_time" name="start_time" class="form-control">
                    </div>

                    <!-- 종료 시간 -->
                    <div class="col-md-5 col-12 mb-3">
                        <label for="end_time">종료일시</label>
                        <input type="datetime-local" id="end_time" name="end_time" class="form-control">
                    </div>
                </div>
            </div>

            <!-- 행선지/상세내역 리스트 -->
            <div id="destination-list" class="col-12">
                <div class="row destination-item mb-3">
                    <div class="col-md-5 col-12">
                        <label>행선지</label>
                        <input type="text" name="location[]" class="form-control" placeholder="행선지를 입력해주세요"
                            onfocus="this.placeholder=''" onblur="this.placeholder='행선지를 입력해주세요'" required>
                    </div>
                    <div class="col-md-5 col-12">
                        <label>상세내역</label>
                        <textarea name="notes[]" class="form-control" placeholder="상세내역을 입력해주세요"
                            onfocus="this.placeholder=''" onblur="this.placeholder='상세내역을 입력해주세요'"></textarea>
                    </div>
                    <div class="col-md-2 col-12 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-btn btn-sm" style="padding-left: 10px;padding-right: 10px" onclick="removeDestination(this)">-</button>
                    </div>
                </div>
            </div>

            <!-- 버튼 -->
            <button type="button" class="btn btn-primary" onclick="addDestination(this)">행선지 추가</button>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn_"><span>등록</span></button>
            </div>
        </form>
    </div>

    <div class="modal fade" id="Modal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="ModalLabel">로그아웃 확인</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="닫기">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body" id="ModalText">
                    정말 로그아웃 하시겠습니까?
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">취소</button>
                    <a class="btn btn-primary" id="ModalBtn" href="#" data-dismiss="modal">확인</a>
                </div>

            </div>
        </div>
    </div>

    <!--  수정 모달 -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document" style="max-width: 95%;">
            <div class="modal-content" style="height: 90vh;">

                <!-- 모달 헤더 -->
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">스케줄 수정</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="닫기">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- 모달 바디 -->
                <div class="modal-body" id="editModalText" style="overflow-y: auto; height: calc(90vh - 120px);">
                    <div class="d-flex justify-content-center align-items-center" style="padding-bottom: 20px;">
                        <form class="row gx-3 gy-2 align-items-center" style="width: 100%; max-width: 900px;" action="update_schedule.php" id="editForm">
                            <input type="hidden" class="schedule-id" name="schedule-id" id="edit-schedule-id">

                            <div>
                                <label style="transform: scale(1.5);">
                                    <input type="radio" name="type_1" value="1" checked>
                                    외근
                                </label>
                                <label style="transform: scale(1.5);margin-left: 1.5rem;">
                                    <input type="radio" name="type_1" value="2">
                                    출장
                                </label>
                            </div>

                            <!-- 외근기간 -->
                            <div class="col-md-12 col-12">
                                <div class="row">
                                    <div class="col-md-5 col-12 mb-3">
                                        <label for="start_time">시작일시</label>
                                        <input type="datetime-local" id="edit_start_time" name="start_time" class="form-control">
                                    </div>
                                    <div class="col-md-5 col-12 mb-3">
                                        <label for="end_time">종료일시</label>
                                        <input type="datetime-local" id="edit_end_time" name="end_time" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <!-- 행선지/상세내역 리스트 -->
                            <div id="edit-destination-list" class="col-12">
                                <div class="row destination-item mb-3">
                                    <div class="col-md-5 col-12">
                                        <label>행선지</label>
                                        <input type="text" name="location[]" class="form-control" placeholder="행선지를 입력해주세요"
                                            onfocus="this.placeholder=''" onblur="this.placeholder='행선지를 입력해주세요'" required>
                                    </div>
                                    <div class="col-md-5 col-12">
                                        <label>상세내역</label>
                                        <textarea name="notes[]" class="form-control" placeholder="상세내역을 입력해주세요"
                                            onfocus="this.placeholder=''" onblur="this.placeholder='상세내역을 입력해주세요'"></textarea>
                                    </div>
                                    <div class="col-md-2 col-12 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger remove-btn btn-sm" style="padding-left: 10px;padding-right: 10px" onclick="removeDestination(this)">-</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 버튼 -->
                            <button type="button" class="btn btn-primary" onclick="addDestination(this)">행선지 추가</button>
                            <div class="mt-3 d-flex gap-2">
                                <!-- <button type="submit" class="btn_"><span>등록</span></button> -->
                            </div>

                            <!-- 모달 푸터 -->
                            <div class="modal-footer">
                                <button class="btn btn-secondary" type="button" data-dismiss="modal">취소</button>
                                <button type="submit" class="btn btn-primary"><span>등록</span></button>
                                <!-- <a class="btn btn-primary" id="editModalBtn" href="#" data-dismiss="modal">확인</a> -->
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>
    </div>



    <!--  개인정보수정 모달 -->
    <div class="modal fade" id="infoModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <!-- 모달 헤더 -->
                <div class="modal-header">
                    <h5 class="modal-title" id="infoModalLabel">개인정보수정</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="닫기">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- 모달 바디 -->
                <div class="modal-body" id="infoModalText" style="overflow-y: auto; height: calc(90vh - 120px);">
                    <div class="d-flex justify-content-center align-items-center" style="padding-bottom: 20px;">
                        <form class="row gx-3 gy-2 align-items-center" style="width: 100%; max-width: 900px;" action="update_schedule.php" id="infoForm">

                            <!-- 행선지/상세내역 리스트 -->
                            <div class="col-md-12 col-12">
                                <label>아이디</label>
                                <input id="edit_id" type="text" name="id" class="form-control" value="<?php echo $_SESSION['user_id']; ?>" readonly required>
                            </div>
                            <div class="col-md-12 col-12">
                                <label>비밀번호</label>
                                <input id="edit_pass" name="password" class="form-control" placeholder="비밀번호를 입력해주세요"
                                    onfocus="this.placeholder=''" onblur="this.placeholder='비밀번호를 입력해주세요'" type="password">
                            </div>
                            <div class="col-md-12 col-12">
                                <label>이름</label>
                                <input id="edit_name" name="name" class="form-control" placeholder="이름을 입력해주세요"
                                    onfocus="this.placeholder=''" onblur="this.placeholder='이름을 입력해주세요'" type="text" required
                                    value="<?php echo $_SESSION['user_name']; ?>">
                            </div>
                            <div class="col-md-12 col-12">
                                <label>직급</label>
                                <input id="edit_position" name="position" class="form-control" placeholder="직급을 입력해주세요"
                                    onfocus="this.placeholder=''" onblur="this.placeholder='직급을 입력해주세요'" type="text" required
                                    value="<?php echo $_SESSION['user_position']; ?>">
                            </div>
                            <div class="col-md-12 col-12">
                                <label>사번</label>
                                <input name="empno" class="form-control" type="text" required readonly
                                    value="<?php echo $_SESSION['emp_no']; ?>">
                            </div>
                            <!-- 모달 푸터 -->
                            <div class="modal-footer">
                                <button class="btn btn-secondary" type="button" data-dismiss="modal">취소</button>
                                <button type="submit" class="btn btn-primary"><span>등록</span></button>
                                <!-- <a class="btn btn-primary" id="editModalBtn" href="#" data-dismiss="modal">확인</a> -->
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>
    </div>




    <div class="container p-4 border border-4 rounded shadow-sm">
        <h5 class="fw-bold mb-3">📌 내 외근 리스트</h5>
        <div class="row" id="listContainer">
            <!-- 카드 1 -->
            <div class="col-md-12 mb-3">
                <div class="card shadow-sm rounded">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start" id="list">
                            <div>
                                <h5 class="card-title mb-1">행선지 : 안산시 단원구 블루닉스</h5>
                                <p class="card-text mb-0">
                                    기간 : 2025.08.19 09:00 ~ 2025.08.19 16:00<br>
                                    상세내역 : A/S 요청확인
                                </p>
                            </div>
                            <div class="d-flex gap-2" id="listBtn">
                                <button class="btn btn-primary btn-sm">지금출발</button>
                                <button class="btn btn-secondary btn-sm">외근종료</button>
                                <button class="btn btn-warning btn-sm">수정</button>
                                <button class="btn btn-danger btn-sm">삭제</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 카드 2 -->
            <div class="col-md-12 mb-3">
                <div class="card shadow-sm rounded">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-1">행선지 : 안산시 단원구 블루닉스</h5>
                                <p class="card-text mb-0">
                                    기간 : 2025.08.19 09:00 ~ 2025.08.19 16:00<br>
                                    상세내역 : A/S 요청확인
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-primary btn-sm">지금출발</button>
                                <button class="btn btn-secondary btn-sm">외근종료</button>
                                <button class="btn btn-warning btn-sm">수정</button>
                                <button class="btn btn-danger btn-sm">삭제</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 카드 3 -->
            <div class="col-md-12 mb-3">
                <div class="card shadow-sm rounded">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-1">행선지 : 안산시 단원구 블루닉스</h5>
                                <p class="card-text mb-0">
                                    기간 : 2025.08.19 09:00 ~ 2025.08.19 16:00<br>
                                    상세내역 : A/S 요청확인
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-primary btn-sm">지금출발</button>
                                <button class="btn btn-secondary btn-sm">외근종료</button>
                                <button class="btn btn-warning btn-sm">수정</button>
                                <button class="btn btn-danger btn-sm">삭제</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/main.js?v=1"></script>
</body>

</html>