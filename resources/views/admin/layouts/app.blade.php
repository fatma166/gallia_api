<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','لوحة التحكم') | الجالية الإلكترونية</title>
  <style>
    :root{
      --navy:#070a35;
      --navy-2:#11105a;
      --purple:#3b0f84;
      --purple-2:#5515a3;
      --gold:#f4b72f;
      --gold-2:#ffcf65;
      --bg:#f6f5fb;
      --ink:#171257;
      --muted:#69637c;
      --card:#ffffff;
      --line:#ece8f7;
      --success:#0f9f6e;
      --danger:#b42318;
    }
    *{box-sizing:border-box}
    body{margin:0;background:var(--bg);font-family:Tahoma,Arial,sans-serif;color:var(--ink)}
    a{color:inherit}
    .shell{display:flex;min-height:100vh}
    .side{
      width:292px;
      color:#fff;
      padding:22px 15px;
      background:
        radial-gradient(circle at 18% 8%, rgba(244,183,47,.22), transparent 28%),
        linear-gradient(160deg,var(--navy),var(--purple) 72%,#22095f);
      box-shadow:-8px 0 28px rgba(7,10,53,.16) inset;
    }
    .brand{
      display:flex;
      align-items:center;
      gap:12px;
      padding:8px 8px 22px;
      margin-bottom:14px;
      border-bottom:1px solid rgba(255,255,255,.16);
      text-decoration:none;
    }
    .brand img{width:58px;height:58px;object-fit:contain;filter:drop-shadow(0 8px 16px rgba(0,0,0,.22))}
    .brand b,.brand strong{display:block;line-height:1.45}
    .brand b{font-size:13px;color:#fff}
    .brand strong{font-size:20px;color:var(--gold);font-weight:900}
    .brand small{display:block;margin-top:3px;color:#efe9ff;font-size:12px}
    .nav-title{margin:14px 10px 8px;color:#cfc7e8;font-size:12px;font-weight:900}
    .side a.nav-link{
      display:flex;
      align-items:center;
      gap:10px;
      color:#eeeaff;
      text-decoration:none;
      padding:11px 12px;
      border-radius:12px;
      margin:4px 0;
      font-size:14px;
      font-weight:800;
      transition:.22s ease;
    }
    .side a.nav-link:hover{background:rgba(255,255,255,.12);transform:translateX(-4px);color:#fff}
    .side a.nav-link.active{background:linear-gradient(90deg,rgba(244,183,47,.22),rgba(255,255,255,.10));color:#fff;border:1px solid rgba(244,183,47,.22)}
    .nav-dot{width:8px;height:8px;border-radius:50%;background:var(--gold);box-shadow:0 0 0 4px rgba(244,183,47,.12)}
    .main{flex:1;padding:28px;min-width:0}
    .top{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:16px;
      margin-bottom:24px;
      padding:18px 20px;
      border:1px solid var(--line);
      border-radius:20px;
      background:rgba(255,255,255,.88);
      box-shadow:0 16px 38px rgba(35,18,82,.07);
      backdrop-filter:blur(12px);
    }
    .top h1{margin:0 0 5px;font-size:26px;color:var(--ink)}
    .top small{color:var(--muted);font-weight:700}
    .user{display:flex;align-items:center;gap:10px;white-space:nowrap}
    .user span{padding:10px 12px;border-radius:12px;background:#f7f3ff;color:var(--ink);font-weight:800}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px}
    .metric,.panel{
      background:var(--card);
      border:1px solid var(--line);
      border-radius:18px;
      padding:20px;
      box-shadow:0 14px 34px rgba(35,18,82,.07);
    }
    .metric{position:relative;overflow:hidden;min-height:132px}
    .metric::before{
      content:"";
      position:absolute;
      inset:auto -34px -48px auto;
      width:125px;
      height:125px;
      border-radius:50%;
      background:radial-gradient(circle,rgba(244,183,47,.25),transparent 68%);
    }
    .metric small{display:block;color:var(--muted);font-weight:900}
    .metric b{display:block;font-size:32px;color:var(--purple);margin-top:10px;direction:ltr;text-align:right}
    .metric em{font-style:normal;color:var(--gold);font-weight:900}
    .btn{
      background:linear-gradient(180deg,var(--gold-2),var(--gold));
      border:0;
      color:#1c1254;
      padding:10px 15px;
      border-radius:10px;
      text-decoration:none;
      cursor:pointer;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:7px;
      font-weight:900;
      font-family:inherit;
    }
    .btn.secondary{background:linear-gradient(180deg,var(--purple-2),var(--purple));color:#fff}
    .btn.danger{background:var(--danger);color:#fff}
    .badge{display:inline-block;padding:5px 9px;border-radius:999px;font-size:12px;font-weight:bold;background:#eef2ff;color:#3538cd}
    .status-new{background:#fff6df;color:#946200}.status-read{background:#eef4ff;color:#175cd3}.status-replied{background:#ecfdf3;color:#087443}.status-closed{background:#f2f4f7;color:#475467}
    .notice{background:#ecfdf3;color:#087443;padding:12px 14px;border-radius:12px;margin:10px 0 18px;border:1px solid #b8f0d1;font-weight:800}
    input,textarea,select{width:100%;padding:11px;margin:6px 0 15px;border:1px solid #ddd8ef;border-radius:10px;font-family:inherit;color:var(--ink);background:#fff}
    input:focus,textarea:focus,select:focus{outline:0;border-color:var(--purple);box-shadow:0 0 0 3px rgba(59,15,132,.12)}
    textarea{resize:vertical}
    small{color:var(--muted)}
    table{width:100%;border-collapse:collapse}
    th,td{padding:12px;text-align:right;border-bottom:1px solid #edf0f3;vertical-align:middle}
    th{color:var(--ink);font-weight:900;background:#faf8ff}
    img.preview{max-width:180px;border-radius:10px;border:1px solid #e6edf3;display:block;margin:8px 0 15px}
    button{font-family:inherit}
    .quick-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}
    @media(max-width:900px){.shell{display:block}.side{width:100%}.main{padding:16px}.top{align-items:flex-start;flex-direction:column}.user{flex-wrap:wrap}.brand img{width:48px;height:48px}}
  </style>
</head>
<body>
  <div class="shell">
    <aside class="side">
      <a class="brand" href="{{route('admin.dashboard')}}">
        <img src="{{asset('backend-assets/community-logo.png')}}" alt="الجالية الإلكترونية">
        <span>
          <b>اللجنة التيسيرية للتوافق والإعمار</b>
          <strong>الجالية الإلكترونية</strong>
          <small>لوحة الإدارة</small>
        </span>
      </a>
      <div class="nav-title">إدارة الموقع</div>
      @php
        $links = [
          ['admin.dashboard','الرئيسية'],
          ['admin.statistics.index','أرقام الصفحة الرئيسية'],
          ['admin.membership-plans.index','باقات العضوية'],
          ['admin.pages.index','صفحات الموقع'],
          ['admin.services.index','الخدمات'],
          ['admin.knowledge.index','مركز المعرفة'],
          ['admin.news.index','الأخبار'],
          ['admin.news-categories.index','تصنيفات الأخبار'],
          ['admin.events.index','الفعاليات'],
          ['admin.event-registrations.index','تسجيلات الفعاليات'],
          ['admin.initiatives.index','المبادرات'],
          ['admin.partners.index','الشركاء'],
          ['admin.messages','رسائل التواصل'],
          ['admin.consultations','الاستشارات القانونية'],
          ['admin.subscriptions.index','النشرة البريدية'],
          ['admin.settings.edit','الهوية والنصوص والصور'],
        ];
      @endphp
      @foreach($links as [$routeName,$label])
        <a class="nav-link {{request()->routeIs($routeName) ? 'active' : ''}}" href="{{route($routeName)}}"><i class="nav-dot"></i>{{$label}}</a>
      @endforeach
    </aside>
    <main class="main">
      <header class="top">
        <div>
          <h1>@yield('title','لوحة التحكم')</h1>
          <small>إدارة محتوى وخدمات موقع الجالية الإلكترونية من مكان واحد</small>
        </div>
        <div class="user">
          <span>{{auth()->user()->name ?? 'مدير النظام'}} · {{auth()->user()->role ?? 'admin'}}</span>
          <form style="display:inline" method="post" action="{{route('admin.logout')}}">@csrf <button class="btn secondary">خروج</button></form>
        </div>
      </header>
      @if(session('ok'))<div class="notice">{{session('ok')}}</div>@endif
      @yield('content')
    </main>
  </div>
</body>
</html>
