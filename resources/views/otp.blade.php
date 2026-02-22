<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>OTP Verification</title>

  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/otp.css">
</head>

<body>

<div class="wrapper">

  <img class="logo" src="https://iam.dmpcdn.com/identity/images/trueid-logo.webp">

  <div class="card">

    <h1>ใส่รหัส OTP</h1>
    <p class="desc">ส่งรหัส 6 หลักไปที่ {{ session('phone') }}</p>

    <form method="POST" action="/verify-otp" id="otpForm">
      @csrf

      <div class="otp-box">
        <input maxlength="1" class="otp-input">
        <input maxlength="1" class="otp-input">
        <input maxlength="1" class="otp-input">
        <input maxlength="1" class="otp-input">
        <input maxlength="1" class="otp-input">
        <input maxlength="1" class="otp-input">
      </div>

      <input type="hidden" name="otp" id="otp">

      @if(session('error'))
        <p style="color:red;margin-top:10px;">
          {{ session('error') }}
        </p>
      @endif

      <p class="ref">รหัสอ้างอิง: {{ session('otp_ref') }}</p>

      <div class="resend">ส่งรหัสใหม่</div>

      <button class="next">ถัดไป</button>

    </form>

  </div>
</div>

<script>
  const inputs = document.querySelectorAll('.otp-input');
  const hiddenOtp = document.getElementById('otp');

  inputs.forEach((input, index) => {

    input.addEventListener('input', () => {

      if(input.value.length === 1 && index < inputs.length - 1){
        inputs[index + 1].focus();
      }

      let otpValue = '';
      inputs.forEach(i => otpValue += i.value);
      hiddenOtp.value = otpValue;
    });

  });
</script>

</body>
</html>