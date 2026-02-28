<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — AI Reply Assistant</title>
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
        .remember-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        .remember-row label { font-size:13px; color:#64748b; font-weight:500; letter-spacing:0; margin:0; display:flex; align-items:center; gap:6px; cursor:pointer; }
        .forgot { font-size:13px; color:#4f46e5; text-decoration:none; font-weight:600; }
        .forgot:hover { text-decoration:underline; }
        .btn-submit { width:100%; background:linear-gradient(135deg,#4f46e5,#7c3aed); color:white; padding:13px; border-radius:10px; font-size:15px; font-weight:700; border:none; cursor:pointer; letter-spacing:0.02em; transition:opacity 0.2s; }
        .btn-submit:hover { opacity:0.9; }
        .divider { text-align:center; margin:24px 0; font-size:13px; color:#94a3b8; }
        .register-link { display:block; text-align:center; background:#f8fafc; border:1.5px solid #e5e7eb; color:#1e293b; padding:12px; border-radius:10px; text-decoration:none; font-size:14px; font-weight:600; transition:all 0.2s; }
        .register-link:hover { border-color:#4f46e5; color:#4f46e5; }
        .alert { background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:12px 14px; border-radius:10px; font-size:13px; margin-bottom:20px; }
        .success { background:#f0fdf4; border:1px solid #bbf7d0; color:#16a34a; padding:12px 14px; border-radius:10px; font-size:13px; margin-bottom:20px; }
    </style>
</head>
<body>

<div class="top-bar">
    <a href="/" class="logo">⚡ AI Reply Assistant</a>
    <a href="/register">Don't have an account? Sign up</a>
</div>

<div class="page">
    <div class="card">
        <div class="card-header">
            <div class="card-icon">🔐</div>
            <h1>Welcome Back</h1>
            <p>Sign in to your account to continue</p>
        </div>

        @if(session('status'))
            <div class="success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>EMAIL ADDRESS</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
            </div>

            <div class="form-group">
                <label>PASSWORD</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>

            <div class="remember-row">
                <label>
                    <input type="checkbox" name="remember" style="width:auto;border:none;padding:0;">
                    Remember me
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="btn-submit"
                onclick="setTimeout(()=>{this.innerHTML='⏳ Signing in...';this.style.opacity='0.7';this.disabled=true;},10);">
                Sign In →
            </button>
        </form>

        <div class="divider">or</div>
        <a href="/register" class="register-link">Create a new account</a>
    </div>
</div>

</body>
</html>