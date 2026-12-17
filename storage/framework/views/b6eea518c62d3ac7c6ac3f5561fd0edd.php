<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($systemName ?? 'Kape Carreto'); ?> — Sign In</title>
    <style>
        :root {
            --bg: #f4ede2;
            --card: #fffdf9;
            --ink: #24160e;
            --muted: #6f5949;
            --espresso: #3b2112;
            --espresso-dark: #27150a;
            --border: #e5d8c5;
            --err-bg: #fdecea;
            --err-ink: #991b1b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink);
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 820px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 310px 1fr;
            box-shadow: 0 12px 30px rgba(36, 22, 14, 0.08);
        }
        @media (max-width: 720px) { .card { grid-template-columns: 1fr; } }
        .left {
            background: var(--espresso);
            color: #fff;
            padding: 28px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 20px;
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .badge {
            width: 42px; height: 42px; border-radius: 10px;
            background: rgba(255,255,255,0.14);
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 15px;
        }
        .loc {
            display: inline-block; margin-top: 14px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.16);
            color: #f6eadc; font-size: 11px; padding: 6px 12px; border-radius: 999px;
        }
        .hero h2 { margin: 0 0 8px; font-size: 24px; line-height: 1.2; }
        .hero p { margin: 0; font-size: 13px; color: #e2cfb9; line-height: 1.45; }
        .foot { font-size: 11px; color: #cbb49c; }
        .right { padding: 32px 30px; display: flex; flex-direction: column; justify-content: center; }
        .right h1 { margin: 0; font-size: 24px; font-weight: 800; }
        .sub { margin: 4px 0 18px; font-size: 13px; color: var(--muted); }
        .alert {
            background: var(--err-bg); color: var(--err-ink); border: 1px solid #f5c2bc;
            border-radius: 10px; padding: 10px 14px; font-size: 13px; font-weight: 600; margin-bottom: 16px;
        }
        .row { margin-bottom: 14px; }
        label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; }
        input {
            width: 100%; padding: 10px 12px; border: 1px solid #d5c4ad;
            border-radius: 10px; font-size: 14px; background: #fff; color: var(--ink);
        }
        .btn {
            width: 100%; padding: 11px 16px; border: none; border-radius: 10px;
            background: var(--espresso); color: #fff; font-size: 14px; font-weight: 700; cursor: pointer;
        }
        .btn:hover { background: var(--espresso-dark); }
    </style>
</head>
<body>
<div class="card">
    <div class="left">
        <div>
            <div class="brand">
                <div class="badge">KC</div>
                <div>
                    <div style="font-weight:800;font-size:16px;"><?php echo e($systemName ?? 'Kape Carreto'); ?></div>
                    <div style="font-size:12px;color:#e2cfb9;">Smart Mobile Cart POS</div>
                </div>
            </div>
            <div class="loc"><?php echo e($locationLabel ?? 'Calapan City, Oriental Mindoro'); ?></div>
        </div>
        <div class="hero">
            <h2>Small cart.<br>Serious coffee.</h2>
            <p>Operations portal for Admin, Manager, and Staff accounts.</p>
        </div>
        <div class="foot"><?php echo e($systemName ?? 'Kape Carreto'); ?> Operations Portal</div>
    </div>
    <div class="right">
        <?php if(session('error')): ?>
            <div class="alert"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><?php echo e($err); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
        <h1>Sign in to <?php echo e($systemName ?? 'Kape Carreto'); ?></h1>
        <div class="sub">Admin &rarr; Manager &rarr; Staff accounts only.</div>
        <form method="POST" action="<?php echo e(route('login.submit')); ?>">
            <?php echo csrf_field(); ?>
            <div class="row">
                <label for="login">Username / Name</label>
                <input id="login" type="text" name="login" value="<?php echo e(old('login')); ?>" required autofocus placeholder="Enter your username or name">
            </div>
            <div class="row">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn">Sign In</button>
        </form>
    </div>
</div>
</body>
</html><?php /**PATH C:\laragon\www\kape-carreto\resources\views/auth/login.blade.php ENDPATH**/ ?>