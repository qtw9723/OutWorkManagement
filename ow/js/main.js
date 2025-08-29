document.addEventListener("DOMContentLoaded", function () {
  $('input[name="datetimes"]').daterangepicker({
    timePicker: true,
    startDate: moment().hour(9).minute(0).second(0),
    endDate: moment().hour(18).minute(0).second(0),
    locale: {
      format: "M/DD HH:mm",
    },
  });
  loadOutworkList();

  var calendarEl = document.getElementById("calendar");

  var calendar = new FullCalendar.Calendar(calendarEl, {
    //상단 버튼들
    headerToolbar: {
      left: "prevYear,prev,next,nextYear today",
      center: "title",
      right: "dayGridMonth,dayGridWeek,dayGridDay,dayGridList",
    },

    timeFormat: "HH:mm", // 24시간 형식으로 표시
    eventDisplay: "block", // 블록 모드로 표시 (줄바꿈 가능)
    dayMaxEventRows: false, // 하루에 여러 줄 표시 허용

    //월별조회
    // initialView: "dayGridMonth",
    initialView: "dayGridDay",

    //월요일부터 시작
    firstDay: 1,

    // 연월 표기법 설정
    titleFormat: function (date) {
      year = date.date.year;
      month = date.date.month + 1;

      return year + "년 " + month + "월";
    },
    eventTimeFormat: {
      // 24시간 형식
      hour: "2-digit",
      minute: "2-digit",
      hour12: false,
    },

    eventContent: (arg) => {
      let el = document.createElement("div");

      // 시간 가져오기 (없으면 '종일')
      let start = arg.event.start;
      let end = arg.event.end;
      // 날짜 객체 → "HH:MM" 포맷 변환
      const formatTime = (date) => {
        if (!date) return "";
        return date.toLocaleTimeString("ko-KR", {
          hour: "2-digit",
          minute: "2-digit",
          hour12: false,
        });
      };
      let timeRange = `${formatTime(start)} ~ ${formatTime(end)}`;

      // 텍스트 줄바꿈
      let parts = arg.event.title.split("|");
      let name = parts[0] || "";
      let destination = parts[1] || "";

      // 원하는 순서대로 HTML 작성
      el.innerHTML = `
    <div style="font-size:0.85em; margin-bottom:2px;">시간: <span style="font-weight:600;">${timeRange}</span></div>
    <div style="font-size:0.85em;">행선지: <span style="font-weight:600;">${destination}</span></div>
  `;

      // 자동 줄바꿈
      el.style.whiteSpace = "normal";
      el.style.wordBreak = "break-word";
      el.style.overflowWrap = "break-word";

      return { domNodes: [el] };
    },

    //DB에서 불러오기
    events: function (fetchInfo, successCallback, failureCallback) {
      fetch("/../api/CalendarEvent.php?type=usr&id=20240002")
        .then((response) => response.json())
        .then((data) => {
          if (data.error) {
            alert("DB 접속 실패: " + data.error);
            failureCallback(data.error);
          } else {
            successCallback(data);
          }
        })
        .catch((error) => {
          alert("이벤트 로드 중 오류 발생" + error.message);
          alert(error.message);
          failureCallback(error);
        });
    },
  });
  calendar.render();
});

$(".button").on("click", function () {
  $(".login")
    .addClass("loading")
    .delay(2200)
    .queue(function () {
      $(this).addClass("active");
    });
});

// datetime 기본값 세팅
function getNow() {
  const now = new Date();
  return now.toISOString().slice(0, 16);
}
function getTomorrow() {
  const now = new Date();
  now.setDate(now.getDate() + 1);
  now.setHours(5, 0, 0, 0);
  return now.toISOString().slice(0, 16);
}
document.getElementById("start_time").value = getNow();
document.getElementById("end_time").value = getTomorrow();

// 행선지/상세내역 세트 추가
function addDestination(button) {
  // 버튼이 속한 form에서 가장 가까운 destination-list 찾기
  const form = button.closest("form");
  const list = form.querySelector(".col-12[id$='destination-list']"); // id가 destination-list로 끝나는 div

  // 템플릿 찾기: 이 폼 내부의 .destination-item
  const template = list.querySelector(".destination-item");
  const clone = template.cloneNode(true);

  // 입력값 초기화
  clone.querySelectorAll("input, textarea").forEach((el) => (el.value = ""));

  list.appendChild(clone);
}

// 행선지/상세내역 삭제
function removeDestination(btn) {
  // 현재 버튼이 속한 리스트 찾기
  const item = btn.closest(".destination-item");
  const list = item.parentElement;
  const items = list.querySelectorAll(".destination-item");

  // 최소 1개는 남기기
  if (items.length === 1) {
    alert("행선지는 최소 1개 이상이어야 합니다.");
    return;
  }

  item.remove();
}

// 메인 등록 버튼 처리
document.querySelector("#mainForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const start = document.getElementById("start_time").value;
  const end = document.getElementById("end_time").value;
  const type = document.querySelector('input[name="type"]:checked').value;
  const destinations = [];

  document.querySelectorAll("#mainForm .destination-item").forEach((item) => {
    const location = item.querySelector("input").value.trim();
    const notes = item.querySelector("textarea").value.trim();
    if (location || notes) {
      destinations.push({ location, notes });
    }
  });

  // 서버로 전송
  fetch("../api/insert_outwork.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      type: type,
      start_time: start,
      end_time: end,
      destinations,
    }),
  })
    // .then((res) => res.json())
    .then((res) => res.text()) // json() 대신 text()로
    .then((text) => {
      return JSON.parse(text); // JSON이면 직접 파싱
    })
    .then((data) => {
      if (data.success) {
        alert("저장 성공!");
        location.reload(); // 페이지 새로고침
      } else {
        alert("저장 실패: " + data.message);
      }
    })
    .catch((err) => {
      console.error(err);
      alert("장애 발생");
    });
});

// 수정 등록 버튼 처리
document.querySelector("#editForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const start = document.getElementById("edit_start_time").value;
  const end = document.getElementById("edit_end_time").value;
  const scheduleId = document.getElementById("edit-schedule-id").value;
  const type = document.querySelector('input[name="type_1"]:checked').value;
  const destinations = [];

  document.querySelectorAll("#editForm .destination-item").forEach((item) => {
    const location = item.querySelector("input").value.trim();
    const notes = item.querySelector("textarea").value.trim();
    if (location || notes) {
      destinations.push({ location, notes });
    }
  });

  // 서버로 전송
  fetch("../api/update_schedule.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      type: type,
      scheduleId: scheduleId,
      start_time: start,
      end_time: end,
      destinations,
    }),
  })
    // .then((res) => res.json())
    .then((res) => res.text()) // json() 대신 text()로
    .then((text) => {
      return JSON.parse(text); // JSON이면 직접 파싱
    })
    .then((data) => {
      if (data.success) {
        alert("저장 성공!");
        location.reload(); // 페이지 새로고침
      } else {
        alert("저장 실패: " + data.message);
      }
    })
    .catch((err) => {
      console.error(err);
      alert("장애 발생");
    });
});


// 개인정보수정 등록 버튼 처리
document.querySelector("#infoForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const pass = document.getElementById("edit_pass").value;
  const name = document.getElementById("edit_name").value;
  const position = document.getElementById('edit_position').value;
  const id = document.getElementById('edit_id').value;

  // 서버로 전송
  fetch("../api/update_profile.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      pass: pass,
      name: name,
      position: position,
    }),
  })
    // .then((res) => res.json())
    .then((res) => res.text()) // json() 대신 text()로
    .then((text) => {
      return JSON.parse(text); // JSON이면 직접 파싱
    })
    .then((data) => {
      if (data.success) {
        alert("정보 변경 성공! 재로그인 해주세요.");
        delete_tokens(id);
        location.href = '/ow/user/logout.php'; // 로그아웃
      } else {
        alert("작업 실패: " + data.message);
      }
    })
    .catch((err) => {
      console.error(err);
      alert("정보 수정중 장애 발생");
    });
});

function delete_tokens($id) {

  fetch("../api/delete_tokens.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      user_id: $id
    }),
  })
    // .then((res) => res.json())
    .then((res) => res.text()) // json() 대신 text()로
    .then((text) => {
      return JSON.parse(text); // JSON이면 직접 파싱
    })
    .catch((err) => {
      console.error(err);
      alert("토큰 삭제에서 장애 발생");
    });
}

function loadOutworkList() {
  fetch("../api/get_outwork_list.php")
    .then((res) => res.json())
    .then((list) => {
      const container = document.querySelector("#listContainer");
      container.innerHTML = "";

      // 스케줄별 그룹핑
      const schedules = [];
      list.forEach((item) => {
        // 마지막 스케줄과 현재 SCHEDULE_ID 비교
        let last = schedules[schedules.length - 1];
        if (!last || last.schedule_id !== item.SCHEDULE_ID) {
          // 새 스케줄 추가
          schedules.push({
            schedule_id: item.SCHEDULE_ID,
            start_date: item.start_date,
            end_date: item.end_date,
            formatted_start_date: item.formatted_start_date,
            formatted_end_date: item.formatted_end_date,
            bt_start_date: item.bt_start_date,
            bt_end_date: item.bt_end_date,
            type: item.type_id,
            locations: [],
          });
          last = schedules[schedules.length - 1];
        }
        // locations 배열에 추가
        last.locations.push({
          location: item.LOCATION,
          remarks: item.REMARKS,
        });
      });
      // 카드 생성
      Object.values(schedules).forEach((schedule) => {
        let locationsHTML = schedule.locations
          .map(
            (l) => `
        <h5 class="card-title mb-1">행선지: ${l.location}</h5>
        <p class="card-text mb-0">상세내역: ${l.remarks}</p>
            <hr>
      `
          )
          .join("");
        const card = `
      <div class="col-md-12 mb-3">
        <div class="card shadow-sm rounded">
          <div class="card-body">
                            <div class="d-flex align-items-flex-start card-name" style="font-size: 4rem;">
          <img src="../images/${
            schedule.type == 1
              ? "briefcase.png"
              : schedule.type == 2
              ? "business-trip.png"
              : "work.png"
          }" class="img-state" alt="상태값"> <h2 class="card-date mb-1">${
          schedule.type == 1 ? "외근" : "출장"
        }</h>
                    </div>
            <h5 class="card-date mb-1">${
              schedule.type == 1
                ? `날짜 : ${schedule.bt_start_date}</h>
              <h5 class="card-date mb-1">시간 : ${schedule.formatted_start_date} ~ ${schedule.formatted_end_date}`
                : schedule.type == 2
                ? `기간 : ${schedule.bt_start_date} ~ ${schedule.bt_end_date}`
                : ""
            }</h>
            <hr style="  border: none; border-top: 2px solid #000; margin: 20px 0;width: 100%;   ">
            <div>
            ${locationsHTML}
            </div>
            <div class="d-flex gap-2 mt-2">
            <button class="btn btn-primary btn-sm btn-start" data-toggle="modal" data-target="#Modal">지금출발</button>
            <button class="btn btn-secondary btn-sm btn-end" data-toggle="modal" data-target="#Modal">외근종료</button>
            <button class="btn btn-warning btn-sm btn-edit" data-toggle="modal" data-target="#editModal">수정</button>
            <button class="btn btn-danger btn-sm btn-delete" data-toggle="modal" data-target="#Modal">삭제</button>
            <input type="hidden" class="schedule-id" value="${
              schedule.schedule_id
            }">
            <input type="hidden" class="start-date" value="${
              schedule.start_date
            }">
            <input type="hidden" class="end-date" value="${schedule.end_date}">
            <input type="hidden" class="schedule-type" value="${schedule.type}">
            </div>
          </div>
        </div>
      </div>`;
        container.insertAdjacentHTML("beforeend", card);
      });
    })
    .catch((err) => console.error(err));
}

function startNow($schedule_id,$end_date) {
  fetch("../api/start_now.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      schedule_id: $schedule_id,
      end_date : $end_date
    }),
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success) {
        alert("시작시간 수정 성공!");
        location.reload(); // 페이지 새로고침
      } else {
        alert("시작시간 수정 실패: " + data.message);
      }
    })
    .catch((err) => {
      console.error(err);
      alert("장애 발생");
    });
}

function endNow($schedule_id,$start_date) {
  // console.log($schedule_id);
  fetch("../api/end_now.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      schedule_id: $schedule_id,
      start_date : $start_date
     }),
  })
    // .then((res) => res.json())
    .then((res) => res.text()) // json() 대신 text()로
    .then((text) => {
      return JSON.parse(text); // JSON이면 직접 파싱
    })
    .then((data) => {
      if (data.success) {
        alert("종료시간 수정 성공!");
        location.reload(); // 페이지 새로고침
      } else {
        alert("종료시간 수정 실패: " + data.message);
      }
    })
    .catch((err) => {
      console.error(err);
      alert("장애 발생");
    });
}

function deleteSchedule($schedule_id) {
  fetch("../api/delete_schedule.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({ schedule_id: $schedule_id }),
  })
    // .then((res) => res.json())
    .then((res) => res.text()) // json() 대신 text()로
    .then((text) => {
      return JSON.parse(text); // JSON이면 직접 파싱
    })
    .then((data) => {
      if (data.success) {
        alert("삭제 성공!");
        location.reload(); // 페이지 새로고침
      } else {
        alert("삭제 실패: " + data.message);
      }
    })
    .catch((err) => {
      console.error(err);
      alert("장애 발생");
    });
}

document.addEventListener("click", function (e) {
  // 버튼 클릭 확인
  if (e.target.matches(".btn-start, .btn-end, .btn-edit, .btn-delete")) {
    // 버튼이 속한 카드(body) 찾기
    const cardBody = e.target.closest(".card-body");
    if (!cardBody) return;

    // 숨겨진 input에서 schedule_id 가져오기
    const scheduleId = cardBody.querySelector(".schedule-id").value;
    const startDate = cardBody.querySelector(".start-date").value;
    const endDate = cardBody.querySelector(".end-date").value;
    const type = cardBody.querySelector(".schedule-type").value;

      // 라디오 버튼 체크
      document.querySelectorAll('input[name="type_1"]').forEach((radio) => {
    radio.checked = (radio.value === type);
  });

    // 어떤 버튼인지 확인
    if (e.target.classList.contains("btn-start")) {
      document.getElementById("ModalLabel").textContent = "지금출발";
      document.getElementById("ModalText").textContent =
        "지금 시간을 출발시간으로 설정하시겠습니까?";
      document.getElementById("ModalBtn").onclick = () => startNow(scheduleId,endDate);
    } else if (e.target.classList.contains("btn-end")) {
      document.getElementById("ModalLabel").textContent = "외근종료";
      document.getElementById("ModalText").textContent =
        "지금 시간을 종료시간으로 설정하시겠습니까?";
      document.getElementById("ModalBtn").onclick = () => endNow(scheduleId,startDate);
    } else if (e.target.classList.contains("btn-edit")) {
      const card = e.target.closest(".card-body");

      document.getElementById("edit_start_time").value = startDate;
      document.getElementById("edit_end_time").value = endDate;
      document.getElementById("edit-schedule-id").value = scheduleId;

      // 행선지/상세내역 초기화
      const editDestinationList = document.getElementById(
        "edit-destination-list"
      );
      editDestinationList.innerHTML = "";

      // locations 데이터
      const locations = Array.from(
        card.querySelectorAll("hr, .card-title, .card-text")
      ).reduce((acc, el, i, arr) => {
        if (el.classList.contains("card-title")) {
          acc.push({
            location: el.textContent.replace("행선지: ", ""),
            remarks: arr[i + 1].textContent.replace("상세내역: ", ""),
          });
        }
        return acc;
      }, []);

      // form에 추가
      locations.forEach((loc) => {
        const itemHTML = `
          <div class="row destination-item mb-3">
            <div class="col-md-5 col-12">
              <label>행선지</label>
              <input type="text" name="location[]" class="form-control" value="${loc.location}" required>
            </div>
            <div class="col-md-5 col-12">
              <label>상세내역</label>
              <textarea name="notes[]" class="form-control">${loc.remarks}</textarea>
            </div>
            <div class="col-md-2 col-12 d-flex align-items-end">
              <button type="button" class="btn btn-danger remove-btn btn-sm" onclick="removeDestination(this)">-</button>
            </div>
          </div>
        `;
        editDestinationList.insertAdjacentHTML("beforeend", itemHTML);
      });
    } else if (e.target.classList.contains("btn-delete")) {
      document.getElementById("ModalLabel").textContent = "삭제";
      document.getElementById("ModalText").textContent =
        "해당 외근 스케줄을 삭제하시겠습니까?";
      document.getElementById("ModalBtn").onclick = () =>
        deleteSchedule(scheduleId);
    }
  }
});
