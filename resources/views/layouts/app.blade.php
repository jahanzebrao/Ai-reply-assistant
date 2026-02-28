<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AI Reply Assistant') }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#f8fafc; color:#1e293b; }
        .top-nav { background:white; padding:14px 32px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 1px 3px rgba(0,0,0,0.1); }
        .nav-logo { font-size:20px; font-weight:800; color:#4f46e5; text-decoration:none; }
        .nav-links { display:flex; gap:16px; align-items:center; }
        .nav-links a { text-decoration:none; color:#64748b; font-size:14px; }
        .nav-links a:hover { color:#4f46e5; }
        .layout { display:flex; min-height:calc(100vh - 52px); }
        .sidebar { width:220px; background:white; border-right:1px solid #e2e8f0; padding:24px 16px; flex-shrink:0; }
        .sidebar a { display:block; padding:10px 14px; border-radius:8px; text-decoration:none; color:#64748b; font-size:14px; margin-bottom:4px; }
        .sidebar a:hover { background:#eef2ff; color:#4f46e5; }
        .sidebar a.active { background:#eef2ff; color:#4f46e5; font-weight:600; }
        .sidebar-title { font-size:11px; text-transform:uppercase; letter-spacing:0.08em; color:#94a3b8; padding:8px 14px; margin-bottom:4px; }
        .main-content { flex:1; padding:32px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="/dashboard" class="nav-logo">⚡ AI Reply Assistant</a>
    <div class="nav-links">
        <a href="/dashboard">Dashboard</a>
        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" style="background:none;border:none;cursor:pointer;color:#64748b;font-size:14px;">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="layout">
    <div class="sidebar">
        <div class="sidebar-title">Tools</div>
        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="/email-reply" class="{{ request()->is('email-reply') ? 'active' : '' }}">📧 Email Reply</a>
        <a href="/support-reply" class="{{ request()->is('support-reply') ? 'active' : '' }}">💬 Support Reply</a>
        <a href="/review-responder" class="{{ request()->is('review-responder') ? 'active' : '' }}">⭐ Review Responder</a>
        <a href="/linkedin-writer" class="{{ request()->is('linkedin-writer') ? 'active' : '' }}">💼 LinkedIn Writer</a>
        <div class="sidebar-title" style="margin-top:16px;">Account</div>
        <a href="/profile">👤 Profile</a>
    </div>

    <div class="main-content">
        @yield('content')
        {{ $slot ?? '' }}
    </div>
</div>

</body>
</html>
