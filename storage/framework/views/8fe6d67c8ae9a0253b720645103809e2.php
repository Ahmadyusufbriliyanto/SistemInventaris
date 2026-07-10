<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak | <?php echo e(config('app.name')); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --base-font: 16px;
            --scale-1: 0.875; /* 14px */
            --scale-2: 1;     /* 16px */
            --scale-3: 1.125; /* 18px */
            --scale-4: 1.375; /* 22px */
            --scale-5: 1.75;  /* 28px */
        }

        body {
            font-family: 'Inter', sans-serif;
            font-size: var(--base-font);
            min-height: 100vh;
            background: radial-gradient(circle at top left, #e0f2fe 0%, #f8fafc 30%, #f1f5f9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: transparent;
            pointer-events: none;
        }

        .container {
            text-align: center;
            max-width: 520px;
            position: relative;
            z-index: 1;
        }

        .error-code {
            font-size: 7rem; /* scaled for readability */
            font-weight: 900;
            line-height: 1;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -3px;
            animation: pulse403 2s ease-in-out infinite;
            margin-bottom: .25rem;
        }

        @keyframes pulse403 {
            0%, 100% { opacity: 1; }
            50% { opacity: .85; }
        }

        .error-icon {
            font-size: 2rem;
            color: #2563eb;
            margin: .5rem 0;
        }

        @keyframes shake {
            0%, 100%  { transform: rotate(0deg); }
            10%, 30%  { transform: rotate(-5deg); }
            20%, 40%  { transform: rotate(5deg); }
            50%       { transform: rotate(0deg); }
        }

        .error-title {
            font-size: 1.75rem; /* headline */
            font-weight: 800;
            color: #0f172a;
            margin-bottom: .35rem;
        }

        .error-message {
            font-size: 1rem; /* body copy */
            color: #475569;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            max-width: 560px;
            margin-left: auto;
            margin-right: auto;
        }

        .error-message strong { color: #0f172a; }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: .9rem 1.75rem;
            border-radius: 12px;
            font-size: 1rem; /* consistent button size */
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: all .18s;
            font-family: 'Inter', sans-serif;
            border: none;
        }

        .btn-danger, .btn-primary-custom {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: #fff;
        }

        .btn-danger:hover, .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37,99,235,.4);
            color: #fff;
        }

        .btn-secondary {
            background: rgba(15,23,42,.06);
            color: #0f172a;
            border: 1px solid rgba(15,23,42,.12);
        }

        .btn-secondary:hover {
            background: rgba(15,23,42,.12);
            color: #0f172a;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(15,23,42,.1), transparent);
            margin: 2rem 0;
        }

        .user-info {
            font-size: .95rem;
            color: #64748b;
        }

        .user-info strong { color: #0f172a; }

        /* Floating circles */
        .circle {
            position: fixed;
            border-radius: 50%;
            animation: floatAround linear infinite;
            opacity: 0;
            pointer-events: none;
            display: none;
        }

        @keyframes floatAround {
            0%   { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-100px) rotate(360deg); }
        }

        .c1 { width:300px; height:300px; background:#2563eb; bottom:-50px; left:-50px; animation-duration:20s; }
        .c2 { width:200px; height:200px; background:#38bdf8; top:-50px; right:-50px; animation-duration:15s; }
        .c3 { width:150px; height:150px; background:#3b82f6; top:40%; left:30%; animation-duration:25s; }
    </style>
</head>
<body>
    <div class="circle c1"></div>
    <div class="circle c2"></div>
    <div class="circle c3"></div>

    <div class="container">
        <div class="error-code">403</div>
        <div class="error-icon"><i class="fa fa-ban" aria-hidden="true"></i></div>
        <h1 class="error-title">Akses Ditolak</h1>
        <p class="error-message">
            Maaf, Anda tidak memiliki izin untuk membuka halaman ini.
            Jika Anda membutuhkan akses, hubungi administrator sistem atau minta izin yang diperlukan.
        </p>

        <div class="action-buttons">
            <a href="<?php if(Auth::check() && Auth::user()->role === 'admin'): ?><?php echo e(route('admin.dashboard')); ?><?php else: ?><?php echo e(route('user.index')); ?><?php endif; ?>" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
            <?php if(Auth::check()): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-primary-custom">
                <i class="fa fa-tachometer-alt"></i> Menu Dasbor
            </a>
            <?php endif; ?>
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-danger">
                    <i class="fa fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>

        <div class="divider"></div>

        <p class="user-info">
            Anda login sebagai: <strong><?php echo e(Auth::check() ? Auth::user()->name . ' (' . Auth::user()->email . ')' : 'Tamu'); ?></strong>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\inventaris\resources\views/errors/403.blade.php ENDPATH**/ ?>