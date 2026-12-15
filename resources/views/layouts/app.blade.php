<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Clinic Appointment Management System')</title>
    <style>
        body{font-family:system-ui,Arial,sans-serif;margin:0;background:#f4f7fa;color:#1f2937}
        nav{background:#0f766e;color:#fff;padding:12px 24px;display:flex;gap:16px;align-items:center}
        nav a{color:#fff;text-decoration:none} nav .sp{flex:1}
        main{max-width:960px;margin:24px auto;padding:0 16px}
        .card{background:#fff;border-radius:8px;padding:20px;box-shadow:0 1px 3px #0002;margin-bottom:16px}
        table{width:100%;border-collapse:collapse} th,td{text-align:left;padding:8px;border-bottom:1px solid #e5e7eb;font-size:14px}
        label{display:block;margin:12px 0 4px;font-weight:600}
        input,select,textarea{width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}
        button,.btn{background:#0f766e;color:#fff;border:0;padding:8px 14px;border-radius:6px;cursor:pointer;text-decoration:none;display:inline-block;font-size:14px}
        .danger{background:#b91c1c} .inline{display:inline} .inline select{width:auto}
        .ok{background:#dcfce7;padding:10px;border-radius:6px;margin-bottom:12px}
        .err{color:#b91c1c;font-size:13px} .row{display:flex;gap:8px;align-items:end}
    </style>
</head>
<body>
<nav>
    <strong>Clinic Appointments</strong>
    @auth
        <a href="{{ route('appointments.index') }}">Appointments</a>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}">Admin</a>
        @endif
        <span class="sp"></span>
        <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit">Logout</button></form>
    @else
        <span class="sp"></span>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endauth
</nav>
<main>
    @if(session('status'))<div class="ok">{{ session('status') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
