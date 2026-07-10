<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Tabibito Pockets</title>
    <meta name="description" content="Masuk ke Tabibito Pockets - Sistem Manajemen Inventaris Modern">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: #dbeafe;
            --accent: #38bdf8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 45%, #f8fbff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .page-shell {
            width: min(1120px, 100%);
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: rgba(255,255,255,0.95);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(37, 99, 235, 0.16);
            border: 1px solid rgba(255,255,255,0.8);
            backdrop-filter: blur(18px);
        }

        .form-panel {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        .login-header { margin-bottom: 2rem; }
        .login-header h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: .4rem;
        }
        .login-header p { font-size: .95rem; color: #64748b; }

        .form-group { margin-bottom: 1.1rem; width: 100%; }
        .form-label {
            display: block;
            font-size: .82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: .45rem;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: .9rem;
        }
        .form-input {
            width: 100%;
            padding: .9rem 1rem .9rem 2.8rem;
            border: 1.5px solid #dbe4f0;
            border-radius: 14px;
            font-size: .95rem;
            font-family: 'Inter', sans-serif;
            color: #0f172a;
            transition: all .2s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }
        .form-input.is-invalid { border-color: #ef4444; }

        .remember-row {
            display: flex;
            align-items: center;
            gap: .55rem;
            margin: 1rem 0 1.35rem;
        }
        .remember-row input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--primary);
        }
        .remember-row label { font-size: .9rem; color: #64748b; cursor: pointer; }

        .btn-login {
            width: 100%;
            padding: .95rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: .95rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            transition: all .2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.25);
        }

        .demo-accounts {
            margin-top: 1.6rem;
            width: 100%;
            background: #f8fbff;
            border-radius: 14px;
            padding: 1rem;
            border: 1px solid #e2e8f0;
        }
        .demo-accounts p {
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: .7rem;
        }
        .demo-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .6rem .75rem;
            border-radius: 10px;
            margin-bottom: .45rem;
            cursor: pointer;
            transition: background .15s;
        }
        .demo-item:hover { background: #eaf4ff; }
        .demo-item:last-child { margin-bottom: 0; }
        .demo-badge {
            font-size: .68rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: .22rem .5rem;
            border-radius: 999px;
        }
        .badge-admin { background: rgba(37,99,235,.12); color: var(--primary); }
        .badge-user { background: rgba(56,189,248,.16); color: #0284c7; }
        .demo-cred { font-size: .78rem; color: #64748b; }

        .visual-panel {
            padding: 3rem;
            background: linear-gradient(135deg, #0f3d7a 0%, #2563eb 45%, #3b82f6 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .visual-panel::before, .visual-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: .18;
        }
        .visual-panel::before {
            width: 260px; height: 260px; background: #fff; top: -90px; right: -70px;
        }
        .visual-panel::after {
            width: 340px; height: 340px; background: #bae6fd; bottom: -150px; left: -100px;
        }
        .brand-wrap { position: relative; z-index: 1; }
        .brand-logo {
            width: 56px; height: 56px;
            border-radius: 16px;
            background: rgba(255,255,255,0.18);
            display: inline-flex;
            align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            backdrop-filter: blur(8px);
        }
        .brand-name {
            font-size: 2.1rem;
            font-weight: 800;
            margin-bottom: .5rem;
            letter-spacing: -.02em;
        }
        .brand-name span { color: #dbeafe; }
        .brand-tagline {
            font-size: .95rem;
            color: rgba(255,255,255,0.82);
            line-height: 1.7;
            max-width: 320px;
            margin-bottom: 1.5rem;
        }
        .info-card {
            position: relative; z-index: 1;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.25);
            backdrop-filter: blur(14px);
            border-radius: 18px;
            padding: 1rem 1.1rem;
            margin-top: .5rem;
        }
        .info-card h3 { font-size: 1rem; margin-bottom: .45rem; }
        .info-card ul { padding-left: 1rem; color: rgba(255,255,255,0.9); font-size: .9rem; line-height: 1.8; }

        @media (max-width: 900px) {
            .page-shell { grid-template-columns: 1fr; }
            .visual-panel { order: -1; }
        }
        @media (max-width: 576px) {
            body { padding: 1rem; }
            .form-panel, .visual-panel { padding: 1.5rem; }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <div class="form-panel">
        <div class="login-header">
            <h2>Selamat Datang 👋</h2>
            <p>Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        <?php if($errors->any()): ?>
            <div style="width:100%; padding:.75rem 1rem; background:#fef2f2; border:1px solid #fecaca; border-radius:10px; color:#991b1b; font-size:.85rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
                <i class="fa fa-circle-xmark"></i> <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form id="login-form" action="<?php echo e(route('login.post')); ?>" method="POST" style="width:100%">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <div class="input-wrapper">
                    <i class="fa fa-envelope"></i>
                    <input type="email" id="email" name="email" class="form-input <?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>"
                        placeholder="nama@email.com" value="<?php echo e(old('email')); ?>" required autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-wrapper">
                    <i class="fa fa-lock"></i>
                    <input type="password" id="password" name="password" class="form-input"
                        placeholder="••••••••" required autocomplete="current-password">
                </div>
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn-login" id="btn-login">
                <i class="fa fa-right-to-bracket"></i> Masuk ke Sistem
            </button>
        </form>

        <div class="demo-accounts">
            <p><i class="fa fa-circle-info me-1"></i> Akun Demo</p>
            <div class="demo-item" onclick="fillDemo('admin@inventaris.com','admin123')">
                <div>
                    <span class="demo-badge badge-admin">Admin</span>
                    <span class="demo-cred ms-2">admin@inventaris.com / admin123</span>
                </div>
                <i class="fa fa-arrow-right" style="color:#94a3b8; font-size:.75rem;"></i>
            </div>
            <div class="demo-item" onclick="fillDemo('user@inventaris.com','user123')">
                <div>
                    <span class="demo-badge badge-user">User</span>
                    <span class="demo-cred ms-2">user@inventaris.com / user123</span>
                </div>
                <i class="fa fa-arrow-right" style="color:#94a3b8; font-size:.75rem;"></i>
            </div>
        </div>
    </div>

    <div class="visual-panel">
        <div class="brand-wrap">
            <div class="brand-logo"><i class="fa fa-star"></i></div>
            <h1 class="brand-name">Tabibito <span>Pockets</span></h1>
            <p class="brand-tagline">Bawa sistem inventaris Anda lebih rapi, cepat, dan terasa modern dari layar pertama.</p>
        </div>

        <div class="info-card">
            <h3>Kenapa pengguna suka?</h3>
            <ul>
                <li>Dashboard yang jelas untuk admin dan user</li>
                <li>Kontrol barang dan transaksi lebih terorganisir</li>
                <li>Antarmuka yang bersih dan nyaman dipakai</li>
            </ul>
        </div>
    </div>
</div>

<script>
    function fillDemo(email, password) {
        document.getElementById('email').value    = email;
        document.getElementById('password').value = password;
        document.getElementById('btn-login').focus();
    }

    document.getElementById('login-form').addEventListener('submit', function() {
        const btn = document.getElementById('btn-login');
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
        btn.disabled = true;
    });
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\inventaris\resources\views/auth/login.blade.php ENDPATH**/ ?>