document.addEventListener("DOMContentLoaded", function () {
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

    //주차별조회
    initialView: "dayGridWeek",
    // initialView: 'dayGridDay', // 하루 단위 뷰 추천 (dayGridDay 또는 timeGridDay)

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
    <div style="font-weight:bold; font-size:1em; margin-bottom:4px;">${name}</div>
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
      fetch("api/CalendarEvent.php")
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

function renderDashboard(users) {
  const leftColumn = document.getElementById("leftColumn");
  const rightColumn = document.getElementById("rightColumn");

  leftColumn.innerHTML = "";
  rightColumn.innerHTML = "";

  users.forEach((user, i) => {
    const type = user.type_id;
    const wcode = user.wcode;
    const isOutwork = !!user.schedule;
    const locations = isOutwork
    ? user.schedule.locations.map((l) => l.location.trim()).join(" / ")
    : "-";
    
    const cardHTML = `
        <div class="mb-4" style="height: 24.5%;">
          <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body h-100">
              <div class="row h-100 align-items-flex-start">
                <div class="col ml-3">
                  <div class="d-flex align-items-flex-start card-name" style="font-size: 4rem;">
                    <img src="images/${
                      type == 1 ? "briefcase.png" : type == 2 ? 'business-trip.png': wcode ? "holiday.png" : "work.png"
                    }" class="img-state" alt="상태값">
                    <span class="h1 font-weight-bold text-gray-800 name" style="margin-left: 10px;">
                      ${user.user_name} 
                    </span>
                    <span class="h1 font-weight-bold text-gray-800" style="margin-left: 10px;">${
                      user.position
                    } ${type == 1 ? "(외근)" : type == 2 ? '(출장)': wcode ? "(휴가)":"(내근)"}</span>
                    ${
                      type == 1
                        ? `<div class="text-gray-600 location time">${formatDate(
                            user.schedule.start_date
                          )} ~ ${formatDate(user.schedule.end_date)}</div>`
                        : type == 2 ?  `<div class="text-gray-600 location time">${formatDate_bt(
                          user.schedule.start_date
                        )} ~ ${formatDate_bt(user.schedule.end_date)}</div>` :""
                    }
                  </div>
                  <div ${
                    isOutwork ? 'class="location-wrap"' : ""
                  } style="font-size: 2.5rem;">
                    <div class="text-gray-600 ${
                      isOutwork ? "location" : ""
                    }">행선지 :&nbsp;${
                                        isOutwork ? '</div><div class="location-value">' : ""
                                      }${locations}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      `;

    const tempDiv = document.createElement("div");
    tempDiv.innerHTML = cardHTML;
    const cardElement = tempDiv.firstElementChild;
    // 좌우 컬럼 배치
    if (i % 2 === 0) leftColumn.appendChild(cardElement);
    else rightColumn.appendChild(cardElement);

    // 길이가 특정 임계치 넘으면 CSS로 스크롤 처리
    const locationValue = cardElement.querySelector(".location-value");
    const locationWrap = cardElement.querySelector(".location-wrap");
    if (locationValue && locationValue?.textContent?.length > 75) {
      locationValue.style.whiteSpace = "nowrap";
      locationValue.style.overflow = "hidden";
      locationValue.style.textOverflow = "ellipsis";
      locationValue.className = "scroll-text";
      locationWrap.className = "scroll-text-wrapper";
      // 원하면 애니메이션으로 좌우 흘러가게 할 수도 있음
      // locationValue.classList.add('scrollable'); 등
    }


  });
}
function formatDate(dateStr) {
  if (!dateStr) return "-";
  const d = new Date(dateStr);
  const pad = (n) => n.toString().padStart(2, "0");
  return `${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

function formatDate_bt(dateStr) {
  if (!dateStr) return "-";
  const d = new Date(dateStr);
  const pad = (n) => n.toString().padStart(2, "0");

  // const year = d.getFullYear()-2000;
  const month = pad(d.getMonth() + 1); // 월은 0부터 시작
  const day = pad(d.getDate());

  return `${month}월 ${day}일`;
}


function fetchDashboard() {
  fetch("api/get_dashboard_list.php")
    .then((res) => res.json())
    .then((users) => {
      renderDashboard(users);
      updateClock(); // 갱신 시각도 함께 표시
    })
    .catch(console.error);
  
  
}

// 5초마다 갱신
setInterval(fetchDashboard, 5000);

// 초기 로드
fetchDashboard();

function updateClock() {
  const now = new Date();
  const pad = n => n.toString().padStart(2, "0");

  const year = now.getFullYear();
  const month = pad(now.getMonth() + 1); // 월은 0부터 시작
  const day = pad(now.getDate());
  const hours = pad(now.getHours());
  const minutes = pad(now.getMinutes());
  const seconds = pad(now.getSeconds());

  document.getElementById("currentTime").textContent = 
    `${year}년 ${month}월 ${day}일 ${hours}:${minutes}:${seconds}`;
}

// 1초마다 갱신
setInterval(updateClock, 1000);
updateClock();
