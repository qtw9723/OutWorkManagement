<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title>비밀번호 해시화</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 30px; }
    label { display: block; margin-top: 20px; font-weight: bold; }
    input, textarea { width: 100%; padding: 10px; margin-top: 5px; font-size: 1rem; }
    textarea { height: 80px; }
  </style>
</head>
<body>

  <h2>비밀번호 해시화 테스트</h2>

  <label for="plain">원래 비밀번호 입력</label>
  <input type="text" id="plain" placeholder="비밀번호를 입력하세요">

  <label for="hashed">해시화된 비밀번호</label>
  <textarea id="hashed" readonly></textarea>

  <script src="js/mig.js"></script>
</body>
</html>
