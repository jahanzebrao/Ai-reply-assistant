<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirm Password — AI Reply Assistant</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#f8fafc; color:#1e293b; min-height:100vh; display:flex; flex-direction:column; }
        .top-bar { background:white; padding:16px 48px; display:flex; align-items:center; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        .logo { font-size:20px; font-weight:800; color:#4f46e5; text-decoration:none; }
        .page { flex:1; display:flex; align-items:center; justify-content:center; padding:40px 20px; }
        .card { background:white; border-radius:20px; padding:48px 44px; width:100%; max-width:440px; box-shadow:0 1px 3px rgba(0,0,0,0.06),0 8px 32px rgba(0,0,0,0.06); }
        .card-icon { width:56px; height:56px; background:linear-gradient(135deg,#4f46e5,#7c3aed); border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:24px; margin:0 auto 16px; }
        .card-header { text-align:center; margin-bottom:32px; }
        .card-header h1 { font-size:22px; font-weight:800; color:#0f172a; margin-bottom:8px; }
        .card-header p { font-size:14px; color:#94a3b8; line-height:1.6; }
        label { display:block; font-size:12px; font-weight:700; color:#374151; margin-bottom:8px; letter-spacing:0.05em; }
        input[type=password] { width:100%; border:1.5px solid #e5e7eb; border-radius:10px; padding:12px 14px; font-size:14px; color:#1e293b; outline:none; font-family:inherit; margin-bottom:20px; transition:border-color 0.2s; }
        input:focus { border-color:#4f46e5; }
        .error { color:#ef4444; font-size:12px; margin-top:-14px; margin-bottom:14px; }
        .btn-submit { width:100%; background:linear-gradient(135deg,#4f46e5,#7c3aed); color:white; padding:13px; border-radius:10px; font-size:15px; font-weight:700; border:none; cursor:pointer; }
        .btn-submit:hover { opacity:0.9; }
    </style>
</head>
<body>
<div class="top-bar">
    <a href="/" class="logo">⚡ AI Reply Assistant</a>
</div>
<div class="page">
    <div class="card">
        <div class="card-header">
            <div class="card-icon">🛡️</div>
            <h1>Confirm Password</h1>
            <p>This is a secure area. Please confirm your password before continuing.</p>
        </div>
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <label>YOUR PASSWORD</label>
            <input type="password" name="password" required autofocus placeholder="Enter your password">
            @error('password') <p class="error">{{ $message }}</p> @enderror
            <button type="submit" class="btn-submit"
                onclick="setTimeout(()=>{this.innerHTML='⏳ Confirming...';this.style.opacity='0.7';this.disabled=true;},10);">
                Confirm & Continue →
            </button>
        </form>
    </div>
</div>
</body>
</html>