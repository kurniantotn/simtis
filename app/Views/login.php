<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, viewport-fit=cover">
    <title>Login - Sistem Manajemen Timbangan Sampah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --green-900:#0f3d1e;
            --green-800:#155c2a;
            --green-700:#1c7a38;
            --green-600:#22913f;
            --green-500:#2fa84e;
            --cream:#f6f8f4;
            --ink:#173319;
            --muted:#6b7a6d;
        }
        *{ box-sizing:border-box; }
        html,body{ height:100%; margin:0; }
        body{
            font-family:'Poppins', system-ui, -apple-system, sans-serif;
            color:var(--ink);
            min-height:100vh;
            min-height:100dvh; /* handles mobile browser chrome */
            position:relative;
            overflow-x:hidden;
        }

        /* ===== Background photo (now shown on all screen sizes) ===== */
        .scene{
            position:fixed;
            inset:0;
            z-index:0;
            background-image:url('assets/bg-login.png');
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
            /* fallback color while image loads / if missing on small screens */
            background-color:#bcd3ac;
        }
        .scene::after{
            content:"";
            position:absolute; inset:0;
            background:linear-gradient(180deg, rgba(6,20,8,.20) 0%, rgba(6,20,8,0) 30%, rgba(6,20,8,0) 55%, rgba(6,20,8,.35) 100%);
        }

        /* ===== Header logo ===== */
        .brand{
            position:absolute;
            top:clamp(16px, 4vw, 34px);
            left:clamp(16px, 4vw, 40px);
            z-index:10;
            display:flex; align-items:center; gap:clamp(8px, 2vw, 14px);
            max-width:calc(100% - 32px);
        }
        .brand .badge{
            width:clamp(38px, 8vw, 56px);
            height:clamp(38px, 8vw, 56px);
            flex:0 0 auto;
            filter:drop-shadow(0 3px 6px rgba(0,0,0,.25));
        }
        .brand .txt h1{
            margin:0;
            font-size:clamp(12px, 2.6vw, 17px);
            letter-spacing:.3px; font-weight:700;
            color:#0e2b12; text-shadow:0 1px 2px rgba(255,255,255,.4);
            line-height:1.25;
        }
        .brand .txt p{
            margin:2px 0 0;
            font-size:clamp(11px, 2.4vw, 15px);
            font-weight:700;
            color:var(--green-700);
            text-shadow:0 1px 2px rgba(255,255,255,.4);
        }

        /* ===== Login card ===== */
        .stage{
            position:relative; z-index:5;
            min-height:100vh;
            min-height:100dvh;
            display:flex; align-items:center; justify-content:center;
            padding:clamp(16px, 5vw, 24px);
        }
        .login-card{
            width:100%;
            max-width:400px;
            background:rgba(255,255,255,.94);
            backdrop-filter:blur(6px);
            -webkit-backdrop-filter:blur(6px);
            border-radius:clamp(16px, 4vw, 22px);
            box-shadow:0 25px 60px rgba(10,40,15,.28);
            padding:clamp(26px, 6vw, 38px) clamp(20px, 6vw, 34px) clamp(24px, 6vw, 34px);
            text-align:center;
            margin:0 auto;
        }
        .icon-wrap{
            width:clamp(84px, 22vw, 120px);
            height:clamp(84px, 22vw, 120px);
            margin:0 auto 14px;
            border-radius:50%;
            display:flex; align-items:center; justify-content:center;
        }
        .icon-wrap svg{ width:100%; height:100%; }

        .login-card h2{
            margin:0;
            font-size:clamp(16px, 4vw, 19px);
            font-weight:800; letter-spacing:.3px;
            color:#12321a;
        }
        .login-card h3{
            margin:2px 0 clamp(16px, 4vw, 22px);
            font-size:clamp(16px, 4vw, 19px);
            font-weight:800; letter-spacing:.3px;
            color:var(--green-600);
        }

        .field{ position:relative; margin-bottom:16px; text-align:left; }
        .field .ic{
            position:absolute; left:16px; top:50%; transform:translateY(-50%);
            color:#9aa79b; display:flex;
        }
        .field label.visually{
            position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0);
        }
        .field input{
            width:100%; padding:15px 16px 15px 46px;
            border-radius:12px; border:1px solid #e2e8e0;
            background:#f6f8f4;
            font-family:inherit;
            font-size:16px; /* prevents iOS auto-zoom on focus */
            color:var(--ink);
            outline:none;
            transition:border-color .15s ease, box-shadow .15s ease;
            -webkit-appearance:none;
            appearance:none;
        }
        .field input::placeholder{ color:#9aa79b; }
        .field input:focus{
            border-color:var(--green-600);
            box-shadow:0 0 0 3px rgba(47,168,78,.15);
        }
        .field input.is-invalid{ border-color:#e0554a; }
        .field .toggle-pass{
            position:absolute; right:14px; top:50%; transform:translateY(-50%);
            background:none; border:none; cursor:pointer; color:#9aa79b; padding:8px;
            display:flex;
            -webkit-tap-highlight-color:transparent;
        }
        .invalid-feedback{ display:block; color:#e0554a; font-size:12.5px; margin:-10px 0 12px 4px; text-align:left; }

        .alert{
            border-radius:10px; padding:10px 14px; font-size:13.5px; margin-bottom:16px; text-align:left;
        }
        .alert-danger{ background:#fdecea; color:#a83226; border:1px solid #f3c8c3; }
        .alert-success{ background:#e9f7ec; color:#1c7a38; border:1px solid #bfe6c8; }

        .remember-row{
            display:flex; align-items:center; gap:8px; margin:2px 0 20px;
            font-size:13px; color:var(--muted); text-align:left;
        }
        .remember-row input{
            accent-color:var(--green-600);
            width:16px; height:16px;
        }

        .btn-login{
            width:100%; border:none; cursor:pointer;
            background:linear-gradient(180deg,var(--green-600),var(--green-800));
            color:#fff; font-weight:700; letter-spacing:.5px; font-size:15px;
            padding:15px; border-radius:12px;
            display:flex; align-items:center; justify-content:center; gap:10px;
            box-shadow:0 10px 22px rgba(21,92,42,.35);
            transition:transform .12s ease, box-shadow .12s ease;
            -webkit-tap-highlight-color:transparent;
            min-height:48px; /* comfortable touch target */
        }
        .btn-login:hover{ transform:translateY(-1px); box-shadow:0 14px 26px rgba(21,92,42,.4); }
        .btn-login:active{ transform:translateY(0); }

        .forgot{
            display:block; margin-top:18px; font-size:12.5px;
            color:var(--muted); text-decoration:none;
            padding:6px; /* larger tap area on mobile */
        }
        .forgot:hover{ color:var(--green-700); text-decoration:underline; }

        /* ===== Tablet & small laptop ===== */
        @media (max-width:900px){
            .login-card{ max-width:380px; }
        }

        /* ===== Mobile phones ===== */
        @media (max-width:576px){
            .stage{ padding:16px; align-items:center; }
            .login-card{
                max-width:100%;
                border-radius:18px;
                box-shadow:0 12px 30px rgba(10,40,15,.3);
            }
            .brand{
                top:14px; left:14px;
            }
            .field input{ padding:14px 14px 14px 44px; }
        }

        /* ===== Very small phones ===== */
        @media (max-width:360px){
            .login-card{ padding:22px 16px 20px; }
            .icon-wrap{ margin-bottom:10px; }
        }

        /* ===== Short viewports (landscape phones) ===== */
        @media (max-height:520px){
            .stage{ align-items:flex-start; padding-top:70px; }
            .icon-wrap{ width:64px; height:64px; margin-bottom:8px; }
            .login-card h3{ margin-bottom:12px; }
            .field{ margin-bottom:10px; }
            .remember-row{ margin-bottom:12px; }
        }

        /* ===== Larger desktop ===== */
        @media (min-width:1400px){
            .login-card{ max-width:430px; }
        }
    </style>
</head>
<body>

<!-- Background photo -->
<div class="scene" aria-hidden="true"></div>

<!-- Brand -->
<!-- <div class="brand">
    <img
        src="<?= base_url('assets/pacitan.png') ?>"
        alt="Logo Kabupaten Pacitan"
        class="badge"
    >
    <div class="txt">
        <h1>DINAS LINGKUNGAN HIDUP</h1>
        <p>KABUPATEN PACITAN</p>
    </div>
</div> -->

<!-- Login stage -->
<div class="stage">
    <div class="login-card">

        <div class="icon-wrap">
            <svg viewBox="0 0 120 120" fill="none">
                <circle cx="60" cy="60" r="52" fill="#eaf5e4"/>
                <path d="M60 12 A48 48 0 0 1 100 46" stroke="#2fa84e" stroke-width="5" fill="none" stroke-linecap="round"/>
                <path d="M60 108 A48 48 0 0 1 20 74" stroke="#2fa84e" stroke-width="5" fill="none" stroke-linecap="round"/>
                <!-- truck -->
                <rect x="24" y="58" width="30" height="18" rx="2" fill="#155c2a"/>
                <path d="M54 62 H68 L76 70 V76 H54 Z" fill="#155c2a"/>
                <rect x="58" y="65" width="10" height="7" fill="#eaf5e4"/>
                <circle cx="34" cy="80" r="5" fill="#0f3d1e"/>
                <circle cx="68" cy="80" r="5" fill="#0f3d1e"/>
                <circle cx="34" cy="80" r="2" fill="#eaf5e4"/>
                <circle cx="68" cy="80" r="2" fill="#eaf5e4"/>
                <line x1="18" y1="80" x2="80" y2="80" stroke="#155c2a" stroke-width="3" stroke-linecap="round"/>
                <!-- scale post -->
                <line x1="90" y1="80" x2="90" y2="46" stroke="#155c2a" stroke-width="3"/>
                <rect x="76" y="30" width="28" height="16" rx="2" fill="#155c2a"/>
                <text x="90" y="41" font-size="8" fill="#7fd06b" text-anchor="middle" font-family="monospace">12340</text>
                <!-- leaves -->
                <path d="M20 44 C14 38 14 30 20 26 C24 32 24 40 20 44 Z" fill="#4fae44"/>
                <path d="M12 52 C6 48 6 40 12 36 C16 42 16 48 12 52 Z" fill="#7fd06b"/>
            </svg>
        </div>

        <h2>SISTEM MANAJEMEN</h2>
        <h3>TIMBANGAN SAMPAH</h3>

        <!-- Tampilkan pesan error -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Tampilkan pesan success -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/login/process') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="field">
                <span class="ic">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </span>
                <label class="visually" for="email">Email</label>
                <input type="email"
                       class="<?= (isset($validation) && $validation->hasError('email')) ? 'is-invalid' : '' ?>"
                       id="email"
                       name="email"
                       value="<?= old('email') ?>"
                       placeholder="Username">
            </div>
            <?php if (isset($validation) && $validation->hasError('email')): ?>
                <div class="invalid-feedback">
                    <?= $validation->getError('email') ?>
                </div>
            <?php endif; ?>

            <div class="field">
                <span class="ic">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <label class="visually" for="password">Password</label>
                <input type="password"
                       class="<?= (isset($validation) && $validation->hasError('password')) ? 'is-invalid' : '' ?>"
                       id="password"
                       name="password"
                       placeholder="Password">
                <button type="button" class="toggle-pass" onclick="togglePassword()" aria-label="Tampilkan password">
                    <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            <?php if (isset($validation) && $validation->hasError('password')): ?>
                <div class="invalid-feedback">
                    <?= $validation->getError('password') ?>
                </div>
            <?php endif; ?>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn-login">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                LOGIN
            </button>
        </form>

        <a href="#" class="forgot">Lupa password?</a>
    </div>
</div>

<script>
    function togglePassword(){
        const input = document.getElementById('password');
        const isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
    }
</script>
</body>
</html>