<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Email — AI Reply Assistant</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#f8fafc; color:#1e293b; min-height:100vh; display:flex; flex-direction:column; }
        .top-bar { background:white; padding:16px 48px; display:flex; align-items:center; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        .logo { font-size:20px; font-weight:800; color:#4f46e5; text-decoration:none; }
        .page { flex:1; display:flex; align-items:center; justify-content:center; padding:40px 20px; }
        .card { background:white; border-radius:20px; padding:48px 44px; width:100%; max-width:480px; box-shadow:0 1px 3px rgba(0,0,0,0.06),0 8px 32px rgba(0,0,0,0.06); text-align:center; }
        .card-icon { width:64px; height:64px; background:linear-gradient(135deg,#4f46e5,#7c3aed); border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:28px; margin:0 auto 20px; }
        h1 { font-size:22px; font-weight:800; color:#0f172a; margin-bottom:12px; }
        p { font-size:14px; color:#64748b; line-height:1.7; margin-bottom:28px; }
        .btn-primary { display:inline-block; width:100%; background:linear-gradient(135deg,#4f46e5,#7c3aed); color:white; padding:13px; border-radius:10px; font-size:15px; font-weight:700; border:none; cursor:pointer; margin-bottom:12px; }
        .btn-primary:hover { opacity:0.9; }
        .btn-logout { display:block; width:100%; background:#f8fafc; border:1.5px solid #e5e7eb; color:#64748b; padding:12px; border-radius:10px; font-size:14px; font-weight:600; cursor:pointer; }
        .btn-logout:hover { border-color:#ef4444; color:#ef4444; }
        .success { background:#f0fdf4; border:1px solid #bbf7d0; color:#16a34a; padding:12px 14px; border-radius:10px; font-size:13px; margin-bottom:20px; }
    </style>
</head>
<body>
<div class="top-bar">
    <a href="/" class="logo">⚡ AI Reply Assistant</a>
</div>
<div class="page">
    <div class="card">
        <div class="card-icon">📧</div>
        <h1>Verify Your Email</h1>
        <p>Thanks for signing up! Before getting started, please verify your email address by clicking the link we just sent you. Didn't receive the email? We'll send another one.</p>
        @if(session('status') == 'verification-link-sent')
            <div class="success">A new verification link has been sent to your email!</div>
        @endif
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary"
                onclick="setTimeout(()=>{this.innerHTML='⏳ Sending...';this.style.opacity='0.7';this.disabled=true;},10);">
                Resend Verification Email
            </button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Log Out</button>
        </form>
    </div>
</div>
</body>
</html>