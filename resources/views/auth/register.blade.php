<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — AI Reply Assistant</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#f8fafc; color:#1e293b; min-height:100vh; display:flex; flex-direction:column; }
        .top-bar { background:white; padding:16px 48px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        .logo { font-size:20px; font-weight:800; color:#4f46e5; text-decoration:none; }
        .top-bar a { font-size:14px; color:#64748b; text-decoration:none; }
        .top-bar a:hover { color:#4f46e5; }
        .page { flex:1; display:flex; align-items:center; justify-content:center; padding:40px 20px; }
        .card { background:white; border-radius:20px; padding:48px 44px; width:100%; max-width:440px; box-shadow:0 1px 3px rgba(0,0,0,0.06),0 8px 32px rgba(0,0,0,0.06); }
        .card-header { text-align:center; margin-bottom:36px; }
        .card-icon { width:56px; height:56px; background:linear-gradient(135deg,#4f46e5,#7c3aed); border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:24px; margin:0 auto 16px; }
        .card-header h1 { font-size:22px; font-weight:800; color:#0f172a; margin-bottom:6px; }
        .card-header p { font-size:14px; color:#94a3b8; }
        .form-group { margin-bottom:18px; }
        label { display:block; font-size:12px; font-weight:700; color:#374151; margin-bottom:8px; letter-spacing:0.05em; }
        input[type=email], input[type=password], input[type=text] { width:100%; border:1.5px solid #e5e7eb; border-radius:10px; padding:12px 14px; font-size:14px; color:#1e293b; outline:none; font-family:inherit; transition:border-color 0.2s; }
        input:focus { border-color:#4f46e5; }
        .error { color:#ef4444; font-size:12px; margin-top:5px; }
        .btn-submit { width:100%; background:linear-gradient(135deg,#4f46e5,#7c3aed); color:white; padding:13px; border-radius:10px; font-size:15px; font-weight:700; border:none; cursor:pointer; letter-spacing:0.02em; transition:opacity 0.2s; margin-top:6px; }
        .btn-submit:hover { opacity:0.9; }
        .divider { text-align:center; margin:24px 0; font-size:13px; color:#94a3b8; }
        .login-link { display:block; text-align:center; background:#f8fafc; border:1.5px solid #e5e7eb; color:#1e293b; padding:12px; border-radius:10px; text-decoration:none; font-size:14px; font-weight:600; transition:all 0.2s; }
        .login-link:hover { border-color:#4f46e5; color:#4f46e5; }
        .alert { background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:12px 14px; border-radius:10px; font-size:13px; margin-bottom:20px; }
        .perks { display:flex; gap:16px; justify-content:center; margin-bottom:28px; flex-wrap:wrap; }
        .perk { font-size:12px; color:#64748b; display:flex; align-items:center; gap:4px; }
    </style>
</head>
<body>

<div class="top-bar">
    <a href="/" class="logo">⚡ AI Reply Assistant</a>
    <a href="/login">Already have an account? Sign in</a>
</div>

<div class="page">
    <div class="card">
        <div class="card-header">
            <div class="card-icon">🚀</div>
            <h1>Create Your Account</h1>
            <p>Start writing perfect replies with AI today</p>
        </div>

        <div class="perks">
            <div class="perk">✅ Free forever</div>
            <div class="perk">✅ No credit card</div>
            <div class="perk">✅ Instant access</div>
        </div>

        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>FULL NAME</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label>EMAIL ADDRESS</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label>PASSWORD</label>
                <input type="password" name="password" required placeholder="Min. 8 characters">
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label>CONFIRM PASSWORD</label>
                <input type="password" name="password_confirmation" required placeholder="Repeat your password">
            </div>

            <button type="submit" class="btn-submit"
                onclick="setTimeout(()=>{this.innerHTML='⏳ Creating account...';this.style.opacity='0.7';this.disabled=true;},10);">
                Create Account →
            </button>
        </form>

        <div class="divider">or</div>
        <a href="/login" class="login-link">Sign in to existing account</a>
    </div>
</div>

</body>
</html>