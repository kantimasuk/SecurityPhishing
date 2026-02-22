<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>

  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/style.css">
</head>

<body>
  <div class="wrapper">

    <img class="logo" src="https://iam.dmpcdn.com/identity/images/trueid-logo.webp" alt="Logo">

    <div class="card">

      <h1>
        เข้าสู่ระบบหรือสมัครสมาชิกด้วย
        <span>TrueID</span>
      </h1>

      <p class="desc">
        หากคุณมีบัญชีอยู่แล้ว เราจะเข้าสู่ระบบให้คุณทันที
      </p>

      <div class="tab">
        <div class="tab-active">
            <img src="https://iam.dmpcdn.com/identity/images/icon-password-white.png" alt="OTP">
            ใส่รหัส OTP
        </div>

        <div class="tab-inactive">
            <img src="https://iam.dmpcdn.com/identity/images/icon-scan-qr-gray.png" alt="QR">
            สแกนรหัส QR
        </div>
      </div>

      {{-- FORM LOGIN --}}
      <form method="POST" action="/login">

        @csrf

        <input type="text" name="phone" placeholder="เบอร์มือถือ">
        <input type="password" name="password" placeholder="รหัสผ่าน">

        <button class="next">ถัดไป</button>

        @if(session('error'))
          <p style="color:red;margin-top:10px;">
            {{ session('error') }}
          </p>
        @endif

      </form>

      <div class="or">หรือ ดำเนินการต่อด้วย</div>

      <div class="social-btn google">
        <img src="https://iam.dmpcdn.com/identity/images/Google.webp">
        Google
      </div>

      <div class="social-btn facebook">
        <img src="https://iam.dmpcdn.com/identity/images/Facebook.webp">
        Facebook
      </div>

      <div class="social-btn apple">
        <img src="https://iam.dmpcdn.com/identity/images/Apple.webp">
        Apple
      </div>

      <p class="policy">
        การคลิกสร้างบัญชีเป็นการแสดงว่าคุณยอมรับ
        <a href="#">ข้อตกลงและเงื่อนไข</a> และ
        <a href="#">นโยบายความเป็นส่วนตัว</a>
      </p>

    </div>
  </div>
</body>
</html>