<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{margin:0;min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#102f4a,#0d8a82);font-family:Tahoma,Arial,sans-serif}
    .box{width:min(420px,90%);background:#fff;padding:36px;border-radius:20px;box-shadow:0 20px 60px #0004}
    input{width:100%;box-sizing:border-box;padding:13px;margin:7px 0 17px;border:1px solid #d8e0e8;border-radius:8px}
    button{width:100%;padding:13px;background:#0d8a82;color:white;border:0;border-radius:8px;font-weight:bold;cursor:pointer}
  </style>
</head>
<body>
  <form class="box" method="post" action="{{route('admin.login.store')}}">
    @csrf
    <h1>الجالية الإلكترونية</h1>
    <p>تسجيل الدخول إلى لوحة التحكم</p>
    <label>البريد الإلكتروني</label>
    <input type="email" name="email" value="{{old('email','admin@community.test')}}">
    <label>كلمة المرور</label>
    <input type="password" name="password" value="password">
    @error('email')<p style="color:#b22">{{$message}}</p>@enderror
    <button>دخول آمن</button>
  </form>
</body>
</html>
