<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--navy:#0f2b56}
        body{background:#eef2f6;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial}
        .login-card{max-width:900px;margin:40px auto;border-radius:12px;overflow:hidden;box-shadow:0 20px 40px rgba(12,30,60,.12);position:relative}
        .left-pane{background-image:url('/images/fotoarea.jpg');background-size:cover;background-position:center;min-height:520px;color:#fff;padding:64px 48px;display:flex;flex-direction:column;justify-content:center;position:relative}
        .left-pane::before{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(4,10,24,.45),rgba(4,10,24,.55));}
        .left-pane h1{font-size:42px;letter-spacing:6px;margin:0 0 24px;font-weight:600;position:relative;z-index:1}
        .left-pane .subtitle{opacity:.95;max-width:320px;position:relative;z-index:1}
        .right-pane{background:#f5f8fc;padding:64px 48px;min-height:520px;display:flex;align-items:center;position:relative;z-index:2}
        .login-card::after{content:'';position:absolute;right:40px;top:60px;width:420px;height:420px;border-radius:16px;background:linear-gradient(180deg,rgba(15,43,86,0.06),rgba(15,43,86,0.03));z-index:1}
        .form-wrap{width:100%;max-width:360px;margin:0 auto}
        .logo{height:56px;margin-bottom:24px}
        .form-title{font-size:28px;font-weight:700;margin-bottom:28px;color:var(--navy);text-align:center}
        .form-label{font-size:14px;color:#6b7280}
        .navy-btn{background:var(--navy);color:#fff;border-radius:12px;padding:10px 20px;border:none;width:100%;box-shadow:none}
        .navy-btn:active{transform:translateY(1px)}
        .input-underline{border:none;border-bottom:1px solid #d1d5db;border-radius:0}
        .password-wrap{position:relative}
        .toggle-pwd{position:absolute;right:8px;bottom:8px;background:none;border:none;cursor:pointer;color:#6b7280;padding:4px 8px}
        .toggle-pwd:hover{color:var(--navy)}
        @media(max-width:900px){.left-pane{display:none}.right-pane{min-height:auto;padding:40px}}
    </style>
</head>
<body>
<div class="login-card d-flex">
    <div class="left-pane col-md-6">
        <h1>WELCOME</h1>
        <p class="subtitle">Selamat datang — silakan masuk untuk mengakses dashboard dan mengelola data.</p>
    </div>
    <div class="right-pane col-md-6">
        <div class="form-wrap">
            <div class="text-center">
                <img src="/images/logo_.png" alt="Logo" class="logo">
            </div>
            <div class="form-title">Login</div>
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control input-underline" required value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" class="form-control input-underline" required>
                        <button type="button" class="toggle-pwd" onclick="togglePassword()">
                            <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <button class="navy-btn">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
    } else {
        passwordInput.type = 'password';
        eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
    }
}
</script>

</body>
</html>
