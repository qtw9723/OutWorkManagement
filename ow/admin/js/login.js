const inputs = document.querySelectorAll(".input");


function addcl(){
  let parent = this.parentNode.parentNode;
  parent.classList.add("focus");
}

function remcl(){
  let parent = this.parentNode.parentNode;
  if(this.value == ""){
    parent.classList.remove("focus");
  }
}


inputs.forEach(input => {
  input.addEventListener("focus", addcl);
  input.addEventListener("blur", remcl);
});


// 한글 밴
const input = document.getElementById('user_id');
const msg = document.getElementById('msg');

function filterValue(e) {
    // 원래 값
    const oldVal = e.target.value;
    // 영어/숫자만 남김
    e.target.value = oldVal.replace(/[^a-zA-Z0-9]/g, '');

    // 값이 바뀌었으면 안내 메시지 표시
    if (oldVal !== e.target.value) {
        msg.style.display = 'inline';
        // 2초 후 자동 숨김
        setTimeout(() => { msg.style.display = 'none'; }, 2000);
    }
}

input.addEventListener('input', filterValue);
input.addEventListener('compositionend', filterValue);

//Source :- https://github.com/sefyudem/Responsive-Login-Form/blob/master/img/avatar.svg