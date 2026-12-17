<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($systemName ?? 'Kape Carreto'); ?> — <?php echo e(strtoupper($role ?? 'STAFF')); ?> Portal</title>
    <style>
        :root {
            --bg: #efe6d8;
            --ink: #24160e;
            --muted: #675040;
            --espresso: #4b2b18;
            --espresso-dark: #2c170c;
            --caramel: #b8793b;
            --caramel-light: #e2a768;

            --glass-panel: linear-gradient(145deg, rgba(255, 254, 250, 0.72), rgba(250, 241, 228, 0.44));
            --glass-card: linear-gradient(155deg, rgba(255, 255, 252, 0.78), rgba(252, 246, 236, 0.48));
            --glass-sidebar: linear-gradient(180deg, rgba(58, 33, 19, 0.84), rgba(34, 18, 10, 0.90));
            --glass-border: rgba(255, 255, 255, 0.68);
            --glass-edge: rgba(75, 43, 24, 0.12);
            --specular: inset 0 1px 0 rgba(255, 255, 255, 0.88), inset 0 -1px 0 rgba(75, 43, 24, 0.08);
            --shadow-glass: 0 14px 34px rgba(36, 22, 14, 0.08), 0 2px 8px rgba(36, 22, 14, 0.04);

            --blur-heavy: blur(26px) saturate(175%);
            --blur-med: blur(16px) saturate(160%);

            --success-bg: rgba(220, 247, 230, 0.76);
            --success-ink: #166534;
            --error-bg: rgba(254, 226, 226, 0.80);
            --error-ink: #991b1b;
            --warn-bg: rgba(254, 243, 199, 0.80);
            --warn-ink: #92400e;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background:
                radial-gradient(circle at 15% 12%, rgba(226, 167, 104, 0.34), transparent 45%),
                radial-gradient(circle at 85% 16%, rgba(184, 121, 59, 0.24), transparent 42%),
                radial-gradient(circle at 72% 88%, rgba(75, 43, 24, 0.16), transparent 48%),
                var(--bg);
            color: var(--ink);
            display: flex;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        .liquid-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .orb {
            position: absolute;
            border-radius: 999px;
            filter: blur(72px);
            opacity: 0.52;
            animation: drift 18s ease-in-out infinite alternate;
        }

        .orb-1 {
            width: 380px;
            height: 380px;
            top: -90px;
            left: 20%;
            background: radial-gradient(circle, rgba(235, 177, 112, 0.65), rgba(184, 121, 59, 0.08));
        }

        .orb-2 {
            width: 340px;
            height: 340px;
            top: 38%;
            right: 12%;
            background: radial-gradient(circle, rgba(255, 232, 198, 0.75), rgba(226, 167, 104, 0.08));
            animation-duration: 22s;
            animation-delay: -6s;
        }

        .orb-3 {
            width: 440px;
            height: 440px;
            bottom: -130px;
            left: 42%;
            background: radial-gradient(circle, rgba(145, 88, 44, 0.34), rgba(184, 121, 59, 0.06));
            animation-duration: 25s;
            animation-delay: -12s;
        }

        @keyframes drift {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(26px, -24px) scale(1.07); }
        }

        .sidebar {
            width: 252px;
            flex-shrink: 0;
            background: var(--glass-sidebar);
            backdrop-filter: var(--blur-heavy);
            -webkit-backdrop-filter: var(--blur-heavy);
            border-right: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.08), 8px 0 32px rgba(24, 12, 6, 0.18);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 18px 14px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 2;
        }

        .side-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 6px 14px;
        }

        .side-badge {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--caramel-light), var(--caramel));
            border: 1px solid rgba(255, 255, 255, 0.45);
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.65), 0 8px 16px rgba(0, 0, 0, 0.25);
            color: #fff;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .side-title { font-weight: 800; font-size: 15px; line-height: 1.2; }
        .side-sub { font-size: 11px; color: #e6d2bc; }

        .loc-pill {
            background: rgba(255, 255, 255, 0.09);
            backdrop-filter: var(--blur-med);
            -webkit-backdrop-filter: var(--blur-med);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25);
            color: #f9efe3;
            font-size: 11px;
            padding: 7px 10px;
            border-radius: 11px;
            margin-bottom: 14px;
            text-align: center;
        }

        .side-nav { display: flex; flex-direction: column; gap: 4px; }

        .side-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 11px;
            color: #f2e1ce;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid transparent;
            transition: all 0.18s ease;
        }

        .side-link:hover {
            background: rgba(255, 255, 255, 0.10);
            border-color: rgba(255, 255, 255, 0.14);
            color: #fff;
            transform: translateX(2px);
        }

        .side-link.active {
            background: linear-gradient(90deg, rgba(226, 167, 104, 0.34), rgba(184, 121, 59, 0.16));
            border-color: rgba(255, 255, 255, 0.28);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 6px 14px rgba(0, 0, 0, 0.18);
            color: #fff;
        }

        .side-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding-top: 12px;
            margin-top: 14px;
            font-size: 12px;
        }

        .main-wrap {
            flex: 1;
            min-width: 0;
            padding: 24px 28px 48px;
            position: relative;
            z-index: 1;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-head h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.02em;
        }

        .page-head p { margin: 4px 0 0; font-size: 13px; color: var(--muted); }

        .date-meta {
            background: var(--glass-card);
            backdrop-filter: var(--blur-med);
            -webkit-backdrop-filter: var(--blur-med);
            border: 1px solid var(--glass-border);
            box-shadow: var(--specular), var(--shadow-glass);
            padding: 9px 14px;
            border-radius: 13px;
            text-align: right;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: var(--muted);
            text-transform: uppercase;
        }

        .date-meta strong {
            display: block;
            font-size: 13px;
            color: var(--ink);
            text-transform: none;
            letter-spacing: 0;
            margin-top: 2px;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 13px;
            margin-bottom: 14px;
            font-size: 13px;
            font-weight: 600;
            backdrop-filter: var(--blur-med);
            -webkit-backdrop-filter: var(--blur-med);
            box-shadow: var(--specular), var(--shadow-glass);
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-ink);
            border: 1px solid rgba(255, 255, 255, 0.55);
        }

        .alert-error {
            background: var(--error-bg);
            color: var(--error-ink);
            border: 1px solid rgba(255, 255, 255, 0.55);
        }

        .delivery-notif {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 13px 16px;
            border-radius: 14px;
            margin-bottom: 14px;
            background: rgba(254, 243, 199, 0.88);
            border: 1px solid rgba(184, 121, 59, 0.45);
            color: #4b2b18;
            box-shadow: var(--shadow-glass);
            font-size: 13px;
        }

        .delivery-notif small {
            display: block;
            color: #675040;
            margin-top: 2px;
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
            align-items: stretch;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .inv-pair {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 0;
        }

        @media (max-width: 600px) {
            .inv-pair {
                grid-template-columns: 1fr;
            }
        }

        .pos-layout {
            display: grid;
            grid-template-columns: 1.65fr 1fr;
            gap: 16px;
            align-items: start;
        }

        @media (max-width: 960px) {
            body { flex-direction: column; }
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.22);
            }
            .pos-layout { grid-template-columns: 1fr; }
            .main-wrap { padding: 18px 14px 40px; }
        }

        .card {
            position: relative;
            background: var(--glass-panel);
            backdrop-filter: var(--blur-heavy);
            -webkit-backdrop-filter: var(--blur-heavy);
            border: 1px solid var(--glass-border);
            box-shadow: var(--specular), var(--shadow-glass);
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .grid-4 .card, .grid-3 .card {
            background: var(--glass-card);
            margin-bottom: 0;
            display: flex;
            flex-direction: column;
        }

        .grid-3 .card > form {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .grid-3 .card > form .card-submit-btn {
            margin-top: auto;
            padding-top: 6px;
        }

        .card:hover {
            border-color: rgba(255, 255, 255, 0.88);
            box-shadow: var(--specular), 0 18px 40px rgba(36, 22, 14, 0.11);
        }

        .grid-4 .card:hover, .grid-3 .card:hover {
            transform: translateY(-2px);
        }

        .card h3 {
            margin: 0 0 14px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--glass-edge);
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
        }
        .kpi-label { font-size: 12px; color: var(--muted); font-weight: 600; }
        .kpi-val { font-size: 26px; font-weight: 800; margin-top: 6px; color: var(--ink); letter-spacing: -0.02em; }
        .kpi-sub { font-size: 11px; color: var(--muted); margin-top: 6px; }

        .bar-track {
            height: 8px;
            background: rgba(75, 43, 24, 0.10);
            border-radius: 999px;
            overflow: hidden;
            margin-top: 10px;
            box-shadow: inset 0 1px 2px rgba(36, 22, 14, 0.08);
        }

        .bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--espresso), var(--caramel));
            border-radius: 999px;
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 13px; }
        th, td {
            padding: 11px 12px;
            border-bottom: 1px solid var(--glass-edge);
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            background: rgba(255, 254, 250, 0.56);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        th:first-child { border-top-left-radius: 11px; border-bottom-left-radius: 11px; }
        th:last-child { border-top-right-radius: 11px; border-bottom-right-radius: 11px; }

        tbody tr { transition: background 0.15s ease; }
        tbody tr:hover { background: rgba(255, 255, 255, 0.42); }

        label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 4px; color: var(--muted); }

        input, select, textarea {
            width: 100%;
            padding: 8px 11px;
            border: 1px solid rgba(255, 255, 255, 0.72);
            outline: 1px solid rgba(75, 43, 24, 0.14);
            border-radius: 11px;
            font-size: 13px;
            background: rgba(255, 255, 255, 0.62);
            backdrop-filter: var(--blur-med);
            -webkit-backdrop-filter: var(--blur-med);
            box-shadow: inset 0 1px 2px rgba(36, 22, 14, 0.04);
            color: var(--ink);
            transition: background 0.15s ease, box-shadow 0.15s ease;
        }

        .kc-select {
            position: relative;
            display: block;
            width: 100%;
        }

        .kc-select::after {
            content: "";
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            pointer-events: none;
            background-color: var(--muted);
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' d='M4 6l4 4 4-4'/%3E%3C/svg%3E") center / contain no-repeat;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' d='M4 6l4 4 4-4'/%3E%3C/svg%3E") center / contain no-repeat;
            transition: transform 0.16s ease, background-color 0.16s ease;
        }

        .kc-select:focus-within::after {
            background-color: var(--espresso);
        }

        .kc-select select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 34px;
            cursor: pointer;
            background: rgba(255, 254, 250, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.82);
            outline: 1px solid rgba(75, 43, 24, 0.18);
            border-radius: 11px;
            color: var(--ink);
            font-weight: 500;
        }

        .kc-select select:hover:not(:disabled) {
            background: rgba(255, 254, 250, 0.92);
            outline-color: rgba(184, 121, 59, 0.45);
        }

        .kc-select select option {
            background: #fbf5ec;
            color: var(--ink);
            padding: 8px 10px;
        }

        .kc-select-inline {
            display: inline-block;
            width: auto;
            min-width: 140px;
        }

        input[type="checkbox"] {
            width: auto;
            padding: 0;
            backdrop-filter: none;
        }

        input:focus, select:focus, textarea:focus {
            background: rgba(255, 255, 255, 0.88);
            outline: 2px solid rgba(184, 121, 59, 0.5);
            box-shadow: 0 0 0 4px rgba(184, 121, 59, 0.14);
        }

        input:disabled, select:disabled, textarea:disabled {
            background: rgba(235, 226, 214, 0.5);
            color: #8d7867;
            cursor: not-allowed;
        }

        .form-row { margin-bottom: 10px; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border: 1px solid rgba(255, 255, 255, 0.42);
            border-radius: 11px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.45), 0 6px 14px rgba(36, 22, 14, 0.14);
            transition: transform 0.15s ease, filter 0.15s ease, box-shadow 0.15s ease;
        }

        .btn:active { transform: scale(0.98); }

        .btn-primary {
            background: linear-gradient(135deg, rgba(96, 57, 32, 0.92), rgba(54, 31, 18, 0.96));
            color: #fff;
        }
        .btn-primary:hover { filter: brightness(1.08); }

        .btn-caramel {
            background: linear-gradient(135deg, rgba(226, 167, 104, 0.95), rgba(184, 121, 59, 0.96));
            color: #fff;
        }
        .btn-caramel:hover { filter: brightness(1.06); }

        .btn-outline {
            background: rgba(255, 255, 255, 0.50);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(75, 43, 24, 0.32);
            color: var(--espresso);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.65);
        }
        .btn-outline:hover { background: rgba(255, 255, 255, 0.78); }

        .btn-danger {
            background: linear-gradient(135deg, rgba(196, 48, 38, 0.92), rgba(153, 27, 27, 0.96));
            color: #fff;
        }
        .btn-danger:hover { filter: brightness(1.06); }

        .btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 9px; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.58);
            border: 1px solid rgba(255, 255, 255, 0.72);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 2px 6px rgba(36, 22, 14, 0.05);
            color: var(--espresso);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .badge-ok {
            background: var(--success-bg);
            border-color: rgba(255, 255, 255, 0.65);
            color: var(--success-ink);
        }

        .badge-warn {
            background: var(--warn-bg);
            border-color: rgba(255, 255, 255, 0.65);
            color: var(--warn-ink);
        }

        .badge-err {
            background: var(--error-bg);
            border-color: rgba(255, 255, 255, 0.65);
            color: var(--error-ink);
        }

        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(195px, 1fr)); gap: 11px; }

        .menu-item {
            border: 1px solid rgba(255, 255, 255, 0.68);
            box-shadow: var(--specular), 0 8px 20px rgba(36, 22, 14, 0.06);
            border-radius: 15px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.56);
            backdrop-filter: var(--blur-med);
            -webkit-backdrop-filter: var(--blur-med);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 8px;
            transition: transform 0.16s ease, background 0.16s ease;
        }

        .menu-item:hover:not(.blocked) {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.78);
        }

        .menu-item.blocked { opacity: 0.55; background: rgba(235, 226, 214, 0.5); }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(24, 13, 7, 0.45);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 60;
        }

        .modal-backdrop.open { display: flex; }

        .modal-box {
            background: linear-gradient(155deg, rgba(255, 254, 251, 0.88), rgba(248, 239, 227, 0.78));
            backdrop-filter: var(--blur-heavy);
            -webkit-backdrop-filter: var(--blur-heavy);
            border-radius: 20px;
            max-width: 480px;
            width: 100%;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.82);
            box-shadow: var(--specular), 0 24px 48px rgba(24, 12, 6, 0.25);
            max-height: 90vh;
            overflow-y: auto;
        }

        .inline-actions { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        .po-item-list { max-height: 240px; overflow-y: auto; border: 1px solid var(--glass-edge); border-radius: 12px; padding: 8px; background: rgba(255, 255, 255, 0.48); }
        .po-item-row { display: grid; grid-template-columns: 1.6fr 82px 104px 96px; gap: 8px; align-items: center; padding: 7px 6px; border-bottom: 1px solid rgba(75, 43, 24, 0.08); font-size: 12px; }
        .po-item-row:last-child { border-bottom: none; }
        @media (max-width: 720px) {
            .po-item-row { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
<div class="liquid-bg" aria-hidden="true">
    <span class="orb orb-1"></span>
    <span class="orb orb-2"></span>
    <span class="orb orb-3"></span>
</div>

<aside class="sidebar">
    <div>
        <div class="side-brand">
            <div class="side-badge">KC</div>
            <div>
                <div class="side-title"><?php echo e($systemName ?? 'Kape Carreto'); ?></div>
                <div class="side-sub"><?php echo e(ucfirst($role ?? 'staff')); ?> Portal</div>
            </div>
        </div>

        <div class="loc-pill"><?php echo e($locationLabel ?? 'Calapan City, Oriental Mindoro'); ?></div>

        <nav class="side-nav">
            <?php if(in_array($role, ['admin', 'manager'], true)): ?>
                <a class="side-link <?php echo e($tab === 'dashboard' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'dashboard'])); ?>">Dashboard</a>
            <?php endif; ?>
            <a class="side-link <?php echo e($tab === 'pos' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'pos'])); ?>">POS</a>
            <?php if($role !== 'manager'): ?>
                <a class="side-link <?php echo e($tab === 'barista' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'barista'])); ?>">Barista Queue</a>
            <?php endif; ?>
            <a class="side-link <?php echo e($tab === 'orders' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'orders'])); ?>">Orders</a>
            <?php if(in_array($role, ['admin', 'manager'], true)): ?>
                <a class="side-link <?php echo e($tab === 'users' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'users'])); ?>">Accounts &amp; Shifts</a>
            <?php endif; ?>
            <a class="side-link <?php echo e($tab === 'inventory' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'inventory'])); ?>">Inventory</a>
            <a class="side-link <?php echo e($tab === 'po' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'po'])); ?>">Purchase Order</a>
            <a class="side-link <?php echo e($tab === 'reports' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'reports'])); ?>">Reports</a>
            <?php if($role === 'admin'): ?>
                <a class="side-link <?php echo e($tab === 'audit' ? 'active' : ''); ?>" href="<?php echo e(route('kc.home', ['tab' => 'audit'])); ?>">Audit Trail</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="side-footer">
        <div style="font-weight:700;margin-bottom:8px;"><?php echo e($currentUser->name); ?> (<?php echo e(strtoupper($role)); ?>)</div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-caramel btn-sm" style="width:100%;">Logout</button>
        </form>
    </div>
</aside>

<div class="main-wrap">
    <div class="page-head">
        <div>
            <h1><?php echo e($tab === 'users' ? 'Accounts & Shifts' : ($tab === 'po' ? 'Purchase Order & Suppliers' : ucfirst($tab))); ?></h1>
            <p>
                <?php if($role === 'manager'): ?>
                    Manager Operations Console &mdash; stock verifications, purchase orders, suppliers, team shifts, and sales reports.
                <?php elseif($role === 'admin'): ?>
                    Admin Oversight Console &mdash; full portal visibility, accounts, reports, and system audit trail.
                <?php else: ?>
                    Cart Staff Workspace &mdash; cash POS, barista queue, orders, inventory logs, and purchase requests.
                <?php endif; ?>
            </p>
        </div>
        <div class="date-meta">
            <?php echo e(strtoupper(now()->format('l, F j'))); ?>

            <strong><?php echo e($locationLabel ?? 'Calapan City, Oriental Mindoro'); ?> &bull; <?php echo e(now()->format('g:i A')); ?></strong>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-error"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <?php if($role === 'manager' && ($readyForStockInOrders ?? collect())->count() > 0): ?>
        <?php $__currentLoopData = $readyForStockInOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rpo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="delivery-notif">
                <div>
                    <strong>Delivery Received &mdash; Ready to Stock-In: <?php echo e($rpo->po_number); ?> (<?php echo e($rpo->resolved_batch_no); ?>)</strong>
                    <small>
                        Supplier: <strong><?php echo e($rpo->supplier->name ?? 'Supplier'); ?></strong> &bull;
                        Items: <?php echo e($rpo->items_summary); ?>

                        <?php if(!empty($rpo->received_by_name)): ?>
                            &bull; Marked received by <?php echo e($rpo->received_by_name); ?>

                        <?php endif; ?>
                    </small>
                </div>
                <a href="<?php echo e(route('kc.home', ['tab' => 'inventory'])); ?>" class="btn btn-primary btn-sm">Go to Stock-In</a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    
    <?php if($tab === 'dashboard' && in_array($role, ['admin', 'manager'], true)): ?>
        <?php if($role === 'manager' && $lowStockItems->count() > 0): ?>
            <div class="alert alert-error">
                Low Stock Alert: <?php echo e($lowStockItems->count()); ?> item(s) reached or fell below threshold
                (<?php echo e($lowStockItems->pluck('item_name')->implode(', ')); ?>). Create a Purchase Order under <strong>Purchase Order &amp; Suppliers</strong>.
            </div>
        <?php endif; ?>

        <div class="grid-4">
            <div class="card">
                <div class="kpi-label">Gross Sales</div>
                <div class="kpi-val">&#8369;<?php echo e(number_format($grossSales, 2)); ?></div>
                <div class="kpi-sub">Today &bull; <?php echo e(now()->format('M j')); ?></div>
            </div>
            <div class="card">
                <div class="kpi-label">Total Orders</div>
                <div class="kpi-val"><?php echo e($orders->count()); ?></div>
                <div class="kpi-sub"><?php echo e($totalItemsSold); ?> items sold</div>
            </div>
            <div class="card">
                <div class="kpi-label">Pending Stock Verifications</div>
                <div class="kpi-val"><?php echo e($pendingStockMovements->count()); ?></div>
                <div class="kpi-sub">Awaiting review</div>
            </div>
            <div class="card">
                <div class="kpi-label">Low Stock Items</div>
                <div class="kpi-val"><?php echo e($lowStockItems->count()); ?></div>
                <div class="kpi-sub">Reorder check</div>
            </div>
        </div>

        <div class="card">
            <h3>Recent Orders</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($ord->order_number); ?></strong></td>
                            <td><?php echo e($ord->customer_name ?? 'Walk-in Customer'); ?></td>
                            <td><span class="badge"><?php echo e(strtoupper($ord->payment_method ?? 'CASH')); ?></span></td>
                            <td>&#8369;<?php echo e(number_format((float)($ord->total ?? $ord->total_amount ?? 0), 2)); ?></td>
                            <td>
                                <span class="badge badge-ok"><?php echo e(ucfirst($ord->status)); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5">No orders recorded yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="kpi-sub">Showing <?php echo e(min(8, $orders->count())); ?> of <?php echo e($orders->count()); ?> orders &bull; Today</div>
        </div>

        <div class="grid-2">
            <div class="card">
                <h3>Payments today</h3>
                <div style="display:flex;justify-content:space-between;font-size:13px;">
                    <span>Cash &bull; <?php echo e($orders->count()); ?> orders</span>
                    <strong>&#8369;<?php echo e(number_format($grossSales, 2)); ?></strong>
                </div>
                <div class="bar-track"><div class="bar-fill" style="width:100%;"></div></div>
            </div>
            <div class="card">
                <h3>Cart readiness</h3>
                <div class="grid-4" style="grid-template-columns:repeat(3,1fr);margin-bottom:0;gap:8px;">
                    <div>
                        <div class="kpi-val" style="font-size:20px;"><?php echo e($inventories->count()); ?></div>
                        <div class="kpi-sub">Inventory items</div>
                    </div>
                    <div>
                        <div class="kpi-val" style="font-size:20px;"><?php echo e($products->count()); ?></div>
                        <div class="kpi-sub">Menu items</div>
                    </div>
                    <div>
                        <div class="kpi-val" style="font-size:20px;"><?php echo e($pendingStockMovements->count()); ?></div>
                        <div class="kpi-sub">Pending reviews</div>
                    </div>
                </div>
            </div>
        </div>

        <?php if($role === 'manager' && $pendingStockMovements->count() > 0): ?>
            <div class="card">
                <h3>Pending Staff Stock Movement Reviews</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Qty</th>
                            <th>Batch</th>
                            <th>Requested By</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $__currentLoopData = $pendingStockMovements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($mv->item_name); ?></td>
                                <td><span class="badge"><?php echo e(strtoupper($mv->movement_type)); ?></span></td>
                                <td><?php echo e($mv->quantity); ?> <?php echo e($mv->unit); ?></td>
                                <td><?php echo e($mv->batch_number ?: '-'); ?></td>
                                <td><?php echo e($mv->requested_by_name); ?></td>
                                <td class="inline-actions">
                                    <form method="POST" action="<?php echo e(route('kc.stock-movements.approve', $mv->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('kc.stock-movements.reject', $mv->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    
    <?php if($tab === 'pos'): ?>
        <div class="pos-layout">
            <div class="card">
                <h3>Menu Items (Cash POS)</h3>
                <div class="menu-grid">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="menu-item <?php echo e(!empty($prod->is_blocked) ? 'blocked' : ''); ?>">
                            <div>
                                <strong><?php echo e($prod->name); ?></strong>
                                <div style="font-size:12px;color:var(--muted);"><?php echo e($prod->category); ?></div>
                                <?php if(!empty($prod->is_blocked)): ?>
                                    <div style="margin-top:6px;"><span class="badge badge-err"><?php echo e($prod->blocked_reason); ?></span></div>
                                <?php endif; ?>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <strong>&#8369;<?php echo e(number_format((float)$prod->price, 2)); ?></strong>
                                <?php if(!empty($prod->is_blocked)): ?>
                                    <button type="button" class="btn btn-outline btn-sm" disabled>Unavailable</button>
                                <?php else: ?>
                                    <button type="button"
                                            class="btn btn-primary btn-sm"
                                            onclick="openCustomizeModal(<?php echo e($prod->id); ?>, <?php echo \Illuminate\Support\Js::from($prod->name)->toHtml() ?>, <?php echo e((float)$prod->price); ?>, <?php echo \Illuminate\Support\Js::from($prod->category ?? '')->toHtml() ?>)">
                                        Customize / Add
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if($role !== 'admin'): ?>
                    <hr style="margin:20px 0;border:none;border-top:1px solid var(--glass-edge);">
                    <h3>Add Menu Item</h3>
                    <form method="POST" action="<?php echo e(route('kc.products.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="grid-2">
                            <div class="form-row">
                                <label>Item Name</label>
                                <input type="text" name="name" required placeholder="e.g. Spanish Latte or Extra Shot">
                            </div>
                            <div class="form-row">
                                <label>Category</label>
                                <div class="kc-select">
                                    <select name="category" id="categorySelect" onchange="toggleCustomCategory(this.value)" required>
                                        <option value="">Select category</option>
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($cat); ?>"><?php echo e($cat); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <option value="__custom__">+ Type new category...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row" id="customCategoryRow" style="display:none;">
                                <label>New Category Name</label>
                                <input type="text" id="customCategoryInput" placeholder="e.g. Seasonal Drinks">
                            </div>
                            <div class="form-row">
                                <label>Price (&#8369;)</label>
                                <input type="number" step="0.01" min="0.01" name="price" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-caramel">Save Menu Item</button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>Current Order Cart</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>Item &amp; Specs</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody id="cartBody">
                        <tr><td colspan="4" style="color:var(--muted);">Cart is empty.</td></tr>
                        </tbody>
                    </table>
                </div>

                <form method="POST" action="<?php echo e(route('kc.orders.store')); ?>" id="orderForm" style="margin-top:14px;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="cart_json" id="cartJsonInput">

                    <div class="form-row">
                        <label>Payment Method</label>
                        <input type="text" value="Cash" readonly>
                    </div>

                    <div class="form-row">
                        <label>Discount (&#8369;)</label>
                        <input type="number" step="0.01" min="0" name="discount" id="discountInput" value="0" oninput="renderCart()">
                    </div>

                    <div class="form-row">
                        <label>Cash Tendered (&#8369;)</label>
                        <input type="number" step="0.01" min="0.01" name="amount_tendered" id="tenderedInput" required oninput="renderCart()">
                    </div>

                    <div style="background:rgba(255,255,255,0.52);border:1px solid rgba(255,255,255,0.65);padding:12px;border-radius:12px;margin-bottom:12px;font-size:13px;">
                        <div>Subtotal: <strong id="cartSubtotalText">&#8369;0.00</strong></div>
                        <div>Total Due: <strong id="cartTotalText">&#8369;0.00</strong></div>
                        <div>Change: <strong id="cartChangeText">&#8369;0.00</strong></div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">Complete Cash Order</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($tab === 'barista' && $role !== 'manager'): ?>
        <div class="card">
            <h3>Barista / Kitchen Order Queue (Real-Time Prep Status)</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Ordered At</th>
                        <th>Items &amp; Customizations</th>
                        <th>Barista Stage</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($ord->order_number); ?></strong></td>
                            <td><?php echo e(optional($ord->created_at)->format('h:i A')); ?></td>
                            <td>
                                <?php $__currentLoopData = $ord->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div><strong><?php echo e($it->quantity); ?>x</strong> <?php echo e($it->product_name); ?></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>
                            <td>
                                <form method="POST" action="<?php echo e(route('kc.orders.kitchen', $ord->id)); ?>" class="inline-actions">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <div class="kc-select kc-select-inline">
                                        <select name="kitchen_status">
                                            <?php $__currentLoopData = ['queued', 'preparing', 'ready', 'served']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($st); ?>" <?php echo e(($ord->kitchen_status ?? 'queued') === $st ? 'selected' : ''); ?>>
                                                    <?php echo e(strtoupper($st)); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">Update Stage</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4">No active orders in the Barista queue.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($tab === 'orders'): ?>
        <div class="card">
            <h3>Orders</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Items</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($ord->order_number); ?></strong></td>
                            <td>
                                <?php $__currentLoopData = $ord->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div><?php echo e($it->quantity); ?>x <?php echo e($it->product_name); ?></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>
                            <td><span class="badge"><?php echo e(strtoupper($ord->payment_method ?? 'CASH')); ?></span></td>
                            <td>&#8369;<?php echo e(number_format((float)($ord->total ?? $ord->total_amount ?? 0), 2)); ?></td>
                            <td>
                                <span class="badge badge-ok"><?php echo e(strtoupper($ord->status)); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5">No orders recorded yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($tab === 'users' && in_array($role, ['admin', 'manager'], true)): ?>
        <datalist id="shiftList">
            <?php $__currentLoopData = ($scheduleOptions['shifts'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($sOpt); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </datalist>

        <div class="grid-2">
            <div class="card">
                <h3>Create Account</h3>
                <form method="POST" action="<?php echo e(route('kc.users.store')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-row">
                        <label>Full Name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-row">
                        <label>Role</label>
                        <div class="kc-select">
                            <select name="role" required>
                                <?php $__currentLoopData = $availableRoles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($rOpt); ?>"><?php echo e(strtoupper($rOpt)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <label>Shift Name (Select or Enter)</label>
                        <input type="text" name="shift_schedule" list="shiftList" value="<?php echo e($scheduleOptions['shifts'][0] ?? 'First Cashier'); ?>" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-row">
                            <label>Shift Start Time</label>
                            <input type="time" name="start_time" value="<?php echo e($scheduleOptions['start_times'][0] ?? '08:00'); ?>" required>
                        </div>
                        <div class="form-row">
                            <label>Shift End Time</label>
                            <input type="time" name="end_time" value="<?php echo e($scheduleOptions['end_times'][0] ?? '16:00'); ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <label>Password (Optional, default: password123)</label>
                        <input type="password" name="password">
                    </div>
                    <button type="submit" class="btn btn-primary">Create Account</button>
                </form>
            </div>

            <div class="card">
                <h3>Assign / Update Shift Hours</h3>
                <form method="POST" action="<?php echo e(route('kc.schedules.save')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-row">
                        <label>Staff / User</label>
                        <div class="kc-select">
                            <select name="user_id" required>
                                <?php $__currentLoopData = $scheduleUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $su): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($su->id); ?>"><?php echo e($su->name); ?> (<?php echo e(strtoupper($su->role)); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <label>Shift Name (Select or Enter)</label>
                        <input type="text" name="shift_name" list="shiftList" value="<?php echo e($scheduleOptions['shifts'][0] ?? 'First Cashier'); ?>" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-row">
                            <label>Start Time</label>
                            <input type="time" name="start_time" value="<?php echo e($scheduleOptions['start_times'][0] ?? '08:00'); ?>" required>
                        </div>
                        <div class="form-row">
                            <label>End Time</label>
                            <input type="time" name="end_time" value="<?php echo e($scheduleOptions['end_times'][0] ?? '16:00'); ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-caramel">Save Shift Schedule</button>
                </form>
            </div>
        </div>

        <div class="card">
            <h3>Accounts &amp; Shift Schedules</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Shift</th>
                        <th>Shift Hours</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $scheduleUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $sc = $scheduleMap[(string) $u->id] ?? null; ?>
                        <tr>
                            <td><strong><?php echo e($u->name); ?></strong></td>
                            <td><span class="badge"><?php echo e(strtoupper($u->role)); ?></span></td>
                            <td><?php echo e($sc['shift_name'] ?? ($u->shift_schedule ?? 'First Cashier')); ?></td>
                            <td><?php echo e($sc['shift_hours'] ?? '08:00 AM - 04:00 PM'); ?></td>
                            <td>
                                <span class="badge <?php echo e($u->is_active ? 'badge-ok' : 'badge-err'); ?>">
                                    <?php echo e($u->is_active ? 'ACTIVE' : 'INACTIVE'); ?>

                                </span>
                            </td>
                            <td class="inline-actions">
                                <?php if($role === 'admin' || $u->role === 'staff'): ?>
                                    <form method="POST" action="<?php echo e(route('kc.users.toggle', $u->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-outline btn-sm">
                                            <?php echo e($u->is_active ? 'Deactivate' : 'Activate'); ?>

                                        </button>
                                    </form>
                                    <?php if((int) $u->id !== (int) $currentUser->id): ?>
                                        <form method="POST" action="<?php echo e(route('kc.users.destroy', $u->id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6">No accounts available.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($tab === 'inventory'): ?>
        <?php if($role !== 'admin'): ?>
            <div class="<?php echo e($role === 'manager' ? 'grid-3' : 'grid-2'); ?>">
                <div class="card">
                    <h3>Add Inventory Item</h3>
                    <form method="POST" action="<?php echo e(route('kc.inventories.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="form-row">
                            <label>Item Name</label>
                            <div class="kc-select">
                                <select name="item_name" id="invItemNameSelect" onchange="toggleCustomInvItem(this.value)" required>
                                    <option value="">Select item name</option>
                                    <?php $__currentLoopData = ($inventoryItemOptions ?? ['16oz Clear Cart Cups', 'Arabica Espresso Beans', 'Fresh Milk', 'Oat Milk (1L)', 'Caramel Syrup', 'Vanilla Syrup', 'Matcha Powder', 'Brown Sugar', 'Whipped Cream', 'Paper Napkins']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($itemOpt); ?>"><?php echo e($itemOpt); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <option value="__custom__">+ Type new item name...</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row" id="customInvItemRow" style="display:none;">
                            <label>New Item Name</label>
                            <input type="text" id="customInvItemInput" placeholder="e.g. Hazelnut Syrup">
                        </div>
                        <div class="inv-pair">
                            <div class="form-row">
                                <label>Unit</label>
                                <div class="kc-select">
                                    <select name="unit" required>
                                        <?php $__currentLoopData = ($inventoryUnits ?? ['L', 'kg', 'pcs', 'cartons', 'packs', 'bottles', 'cans']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($uOpt); ?>"><?php echo e($uOpt); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <label>Initial Stock</label>
                                <input type="number" step="0.01" min="0" name="stock_qty" required value="0">
                            </div>
                        </div>
                        <div class="inv-pair">
                            <div class="form-row">
                                <label>Low Stock Threshold</label>
                                <input type="number" step="0.01" min="0" name="reorder_level" required value="5">
                            </div>
                            <div class="form-row">
                                <label>Unit Cost (&#8369;)</label>
                                <input type="number" step="0.01" min="0" name="unit_cost" value="0.00" placeholder="0.00">
                            </div>
                        </div>
                        <div class="form-row">
                            <label>Batch # (Optional)</label>
                            <div class="kc-select">
                                <select name="batch_number" id="addInvBatchSelect" onchange="toggleCustomBatch('addInvBatchSelect', 'customAddInvBatchRow', 'customAddInvBatchInput')">
                                    <?php if(!empty($nextBatchNumber)): ?>
                                        <option value="<?php echo e($nextBatchNumber); ?>" selected><?php echo e($nextBatchNumber); ?> (Auto)</option>
                                    <?php else: ?>
                                        <option value="">Select batch # (optional)</option>
                                    <?php endif; ?>
                                    <?php $__currentLoopData = ($batchNumbers ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bNo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($bNo) && $bNo !== ($nextBatchNumber ?? null)): ?>
                                            <option value="<?php echo e($bNo); ?>"><?php echo e($bNo); ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <option value="__custom__">+ Type custom batch #...</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row" id="customAddInvBatchRow" style="display:none;">
                            <label>Custom Batch #</label>
                            <input type="text" id="customAddInvBatchInput" placeholder="e.g. BATCH-20261217-001">
                        </div>
                        <div class="form-row">
                            <label class="inline-actions" style="cursor:pointer;">
                                <input type="checkbox" name="is_perishable" value="1" id="perishableCheck" onchange="toggleExpiryInput()">
                                <span>Perishable item (has expiration date)</span>
                            </label>
                        </div>
                        <div class="form-row" id="expiryRow" style="display:none;">
                            <label>Expiration Date</label>
                            <input type="date" name="expiration_date" id="expiryInput" min="<?php echo e(now()->toDateString()); ?>" data-min-today="1">
                        </div>
                        <div class="card-submit-btn">
                            <button type="submit" class="btn btn-primary" style="width:100%;">Save Inventory Item</button>
                        </div>
                    </form>
                </div>

                <?php if($role === 'manager'): ?>
                    <div class="card">
                        <h3>Stock-In (Delivery)</h3>
                        <form method="POST" action="<?php echo e(route('kc.stock-in')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="form-row">
                                <label>Inventory Item</label>
                                <div class="kc-select">
                                    <select name="inventory_id" required>
                                        <?php $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($inv->id); ?>"><?php echo e($inv->item_name); ?> (<?php echo e($inv->stock_qty); ?> <?php echo e($inv->unit); ?>)</option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="inv-pair">
                                <div class="form-row">
                                    <label>Quantity Added</label>
                                    <input type="number" step="0.01" min="0.01" name="quantity" required>
                                </div>
                                <div class="form-row">
                                    <label>Batch #</label>
                                    <div class="kc-select">
                                        <select name="batch_number" id="stockInBatchSelect" onchange="toggleCustomBatch('stockInBatchSelect', 'customStockInBatchRow', 'customStockInBatchInput')">
                                            <?php if(!empty($nextBatchNumber)): ?>
                                                <option value="<?php echo e($nextBatchNumber); ?>" selected><?php echo e($nextBatchNumber); ?></option>
                                            <?php else: ?>
                                                <option value="">Select batch #</option>
                                            <?php endif; ?>
                                            <?php $__currentLoopData = ($batchNumbers ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bNo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if(!empty($bNo) && $bNo !== ($nextBatchNumber ?? null)): ?>
                                                    <option value="<?php echo e($bNo); ?>"><?php echo e($bNo); ?></option>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <option value="__custom__">+ Type custom batch #...</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row" id="customStockInBatchRow" style="display:none;">
                                <label>Custom Stock-In Batch #</label>
                                <input type="text" id="customStockInBatchInput" placeholder="e.g. BATCH-20261217-001">
                            </div>
                            <div class="inv-pair">
                                <div class="form-row">
                                    <label>PO # (Optional)</label>
                                    <input type="text" name="po_number" placeholder="<?php echo e($nextPoNumber ?? ''); ?>">
                                </div>
                                <div class="form-row">
                                    <label>Expiration Date</label>
                                    <input type="date" name="expiration_date" min="<?php echo e(now()->toDateString()); ?>" data-min-today="1">
                                </div>
                            </div>
                            <div class="form-row">
                                <label>Remarks</label>
                                <input type="text" name="remarks" placeholder="Supplier delivery note">
                            </div>
                            <div class="card-submit-btn">
                                <button type="submit" class="btn btn-caramel" style="width:100%;">Submit Stock-In</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <h3>Stock-Out / Spoilage</h3>
                    <form method="POST" action="<?php echo e(route('kc.stock-out')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="form-row">
                            <label>Inventory Item</label>
                            <div class="kc-select">
                                <select name="inventory_id" required>
                                    <?php $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($inv->id); ?>"><?php echo e($inv->item_name); ?> (<?php echo e($inv->stock_qty); ?> <?php echo e($inv->unit); ?>)</option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="inv-pair">
                            <div class="form-row">
                                <label>Quantity Deducted</label>
                                <input type="number" step="0.01" min="0.01" name="quantity" required>
                            </div>
                            <div class="form-row">
                                <label>Reason</label>
                                <div class="kc-select">
                                    <select name="reason" required>
                                        <option value="used">Used / Prep</option>
                                        <option value="expired">Expired</option>
                                        <option value="spilled">Spilled</option>
                                        <option value="damaged">Damaged</option>
                                        <option value="disposal">Disposal</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <label>Batch # (Optional)</label>
                            <div class="kc-select">
                                <select name="batch_number" id="stockOutBatchSelect" onchange="toggleCustomBatch('stockOutBatchSelect', 'customStockOutBatchRow', 'customStockOutBatchInput')">
                                    <option value="">Select batch # (optional)</option>
                                    <?php if(!empty($nextBatchNumber)): ?>
                                        <option value="<?php echo e($nextBatchNumber); ?>"><?php echo e($nextBatchNumber); ?> (Current)</option>
                                    <?php endif; ?>
                                    <?php $__currentLoopData = ($batchNumbers ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bNo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($bNo) && $bNo !== ($nextBatchNumber ?? null)): ?>
                                            <option value="<?php echo e($bNo); ?>"><?php echo e($bNo); ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <option value="__custom__">+ Type custom batch #...</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row" id="customStockOutBatchRow" style="display:none;">
                            <label>Custom Batch #</label>
                            <input type="text" id="customStockOutBatchInput" placeholder="e.g. BATCH-20261217-001">
                        </div>
                        <div class="form-row">
                            <label>Remarks</label>
                            <input type="text" name="remarks" placeholder="Reason notes">
                        </div>
                        <div class="card-submit-btn">
                            <button type="submit" class="btn btn-danger" style="width:100%;">Submit Stock-Out</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <h3>Inventory Masterlist</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Item</th>
                        <th>Batch #</th>
                        <th>Stock</th>
                        <th>Threshold</th>
                        <th>Expiry</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $rowBatch = $inv->batch_number ?? $inv->batch_no ?? ($inv->display_batch_no ?? null);
                        ?>
                        <tr>
                            <td><strong><?php echo e($inv->item_name); ?></strong></td>
                            <td><?php echo e((!empty($rowBatch) && $rowBatch !== '-') ? $rowBatch : '-'); ?></td>
                            <td><?php echo e($inv->stock_qty); ?> <?php echo e($inv->unit); ?></td>
                            <td><?php echo e($inv->low_threshold); ?> <?php echo e($inv->unit); ?></td>
                            <td><?php echo e($inv->expiration_date ?? '-'); ?></td>
                            <td>
                                <?php if($inv->is_expired_item): ?>
                                    <span class="badge badge-err">EXPIRED</span>
                                <?php elseif($inv->is_low_stock): ?>
                                    <span class="badge badge-warn">LOW STOCK</span>
                                <?php else: ?>
                                    <span class="badge badge-ok">OK</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6">No inventory items found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h3>Stock Movements</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>Batch / PO</th>
                        <th>By</th>
                        <th>Status</th>
                        <?php if($role === 'manager'): ?>
                            <th>Review</th>
                        <?php endif; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $stockMovements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $mvBatch = $mv->batch_number ?? $mv->batch_no ?? null;
                        ?>
                        <tr>
                            <td><strong><?php echo e($mv->item_name); ?></strong></td>
                            <td><span class="badge"><?php echo e(strtoupper($mv->movement_type)); ?></span></td>
                            <td><?php echo e($mv->direction === 'out' ? '-' : '+'); ?><?php echo e($mv->quantity); ?> <?php echo e($mv->unit); ?></td>
                            <td><?php echo e(!empty($mvBatch) ? $mvBatch : '-'); ?> <?php echo e(!empty($mv->po_number) ? '('.$mv->po_number.')' : ''); ?></td>
                            <td><?php echo e($mv->requested_by_name); ?></td>
                            <td>
                                <span class="badge <?php echo e($mv->status === 'approved' ? 'badge-ok' : ($mv->status === 'rejected' ? 'badge-err' : 'badge-warn')); ?>">
                                    <?php echo e(strtoupper($mv->status)); ?>

                                </span>
                            </td>
                            <?php if($role === 'manager'): ?>
                                <td class="inline-actions">
                                    <?php if($mv->status === 'pending'): ?>
                                        <form method="POST" action="<?php echo e(route('kc.movements.approve', $mv->id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                                        </form>
                                        <form method="POST" action="<?php echo e(route('kc.movements.reject', $mv->id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color:var(--muted);font-size:12px;">Reviewed</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="<?php echo e($role === 'manager' ? 7 : 6); ?>">No stock movements recorded yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($tab === 'po'): ?>
        <?php if($role !== 'admin'): ?>
            <div class="card">
                <h3>Create Purchase Order</h3>
                <form method="POST" action="<?php echo e(route('kc.po.store')); ?>" id="poCreateForm">
                    <?php echo csrf_field(); ?>
                    <div class="grid-4">
                        <div class="form-row">
                            <label>PO Number</label>
                            <input type="text" name="po_number" value="<?php echo e($nextPoNumber ?? ''); ?>" required>
                        </div>
                        <div class="form-row">
                            <label>Batch Number</label>
                            <input type="text" name="batch_number" value="<?php echo e($nextBatchNumber ?? ''); ?>" required>
                        </div>
                        <div class="form-row">
                            <label>Supplier</label>
                            <div class="kc-select">
                                <select name="supplier_id" required>
                                    <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <option value="<?php echo e($sup->id); ?>"><?php echo e($sup->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <option value="">Add a supplier below first</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <label>Total Amount Needed (&#8369;)</label>
                            <input type="number" step="0.01" min="0.01" name="total_amount" id="poTotalAmount" value="0.00" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <label>Select Items, Quantity &amp; Unit Cost</label>
                        <div class="po-item-list">
                            <div class="po-item-row" style="font-weight:700;color:var(--muted);">
                                <div>Item</div>
                                <div>Qty</div>
                                <div>Unit Cost (&#8369;)</div>
                                <div style="text-align:right;">Line Total</div>
                            </div>
                            <?php $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="po-item-row">
                                    <label class="inline-actions" style="margin:0;cursor:pointer;color:var(--ink);">
                                        <input type="checkbox" class="po-chk" data-idx="<?php echo e($idx); ?>" name="selected_items[<?php echo e($idx); ?>]" value="<?php echo e($inv->item_name); ?> | <?php echo e($inv->unit); ?>" onchange="recalcPoTotal()">
                                        <span><?php echo e($inv->item_name); ?> (<?php echo e($inv->unit); ?>)</span>
                                    </label>
                                    <input type="number" class="po-qty" data-idx="<?php echo e($idx); ?>" name="item_qty[<?php echo e($idx); ?>]" min="1" value="1" oninput="recalcPoTotal()">
                                    <input type="number" step="0.01" min="0" class="po-cost" data-idx="<?php echo e($idx); ?>" name="item_unit_cost[<?php echo e($idx); ?>]" value="<?php echo e(number_format((float)($inv->suggested_unit_cost ?? 0), 2, '.', '')); ?>" oninput="recalcPoTotal()">
                                    <div class="po-line-sub" id="poLineSub_<?php echo e($idx); ?>" style="text-align:right;font-weight:700;">&#8369;0.00</div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Purchase Order</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if(in_array($role, ['admin', 'manager'], true)): ?>
            <div class="grid-2">
                <div class="card">
                    <h3>Add Supplier</h3>
                    <form method="POST" action="<?php echo e(route('kc.suppliers.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="grid-2" style="margin-bottom:0;gap:10px;">
                            <div class="form-row">
                                <label>Supplier Name</label>
                                <input type="text" name="name" required placeholder="e.g. Baguio Coffee & Milk Supplies">
                            </div>
                            <div class="form-row">
                                <label>Contact Person</label>
                                <input type="text" name="contact_person" placeholder="e.g. Meigan">
                            </div>
                            <div class="form-row">
                                <label>Phone / Mobile</label>
                                <input type="text" name="phone" placeholder="e.g. 0945-534-9538">
                            </div>
                            <div class="form-row">
                                <label>Items Supplied</label>
                                <input type="text" name="items_supplied" placeholder="e.g. Arabica Beans, Fresh Milk">
                            </div>
                        </div>
                        <div class="form-row">
                            <label>Address / Notes</label>
                            <input type="text" name="address" placeholder="Calapan City, Oriental Mindoro">
                        </div>
                        <button type="submit" class="btn btn-caramel btn-sm">Add Supplier</button>
                    </form>
                </div>

                <div class="card">
                    <h3>Registered Suppliers (<?php echo e($suppliers->count()); ?>)</h3>
                    <div class="table-wrap">
                        <table>
                            <thead>
                            <tr>
                                <th>Supplier</th>
                                <th>Contact</th>
                                <th>Phone</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><strong><?php echo e($sup->name); ?></strong></td>
                                    <td><?php echo e($sup->contact_person ?? ($sup->contact_name ?? '-')); ?></td>
                                    <td><?php echo e($sup->phone ?? ($sup->contact_number ?? '-')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="3">No suppliers yet. Add one on the left.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                <h3 style="margin:0;border:none;padding:0;">Purchase Orders</h3>
                <div class="inline-actions">
                    <a href="<?php echo e(route('kc.po.csv', ['po_start_date' => $poStart, 'po_end_date' => $poEnd, 'po_supplier_id' => $poSupplierFilter])); ?>" class="btn btn-outline btn-sm">Export CSV</a>
                    <a href="<?php echo e(route('kc.po.pdf', ['po_start_date' => $poStart, 'po_end_date' => $poEnd, 'po_supplier_id' => $poSupplierFilter])); ?>" target="_blank" class="btn btn-caramel btn-sm">Print / PDF</a>
                </div>
            </div>

            <form method="GET" action="<?php echo e(route('kc.home')); ?>" class="grid-4" style="margin-bottom:14px;">
                <input type="hidden" name="tab" value="po">
                <div>
                    <label>Start Date</label>
                    <input type="date" name="po_start_date" value="<?php echo e($poStart); ?>">
                </div>
                <div>
                    <label>End Date</label>
                    <input type="date" name="po_end_date" value="<?php echo e($poEnd); ?>">
                </div>
                <div>
                    <label>Supplier</label>
                    <div class="kc-select">
                        <select name="po_supplier_id">
                            <option value="">All Suppliers</option>
                            <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sup->id); ?>" <?php echo e((string)$poSupplierFilter === (string)$sup->id ? 'selected' : ''); ?>><?php echo e($sup->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div style="display:flex;align-items:flex-end;gap:6px;">
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    <a href="<?php echo e(route('kc.home', ['tab' => 'po'])); ?>" class="btn btn-outline btn-sm">Reset</a>
                </div>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>PO #</th>
                        <th>Batch #</th>
                        <th>Supplier</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <?php if($role !== 'admin'): ?>
                            <th>Action</th>
                        <?php endif; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $purchaseOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($po->po_number); ?></strong></td>
                            <td><?php echo e($po->resolved_batch_no); ?></td>
                            <td><?php echo e($po->supplier->name ?? 'N/A'); ?></td>
                            <td><?php echo e($po->items_summary); ?></td>
                            <td><strong>&#8369;<?php echo e(number_format((float)$po->total_amount, 2)); ?></strong></td>
                            <td>
                                <span class="badge <?php echo e(in_array($po->display_status, ['received', 'approved', 'stocked_in'], true) ? 'badge-ok' : 'badge-warn'); ?>">
                                    <?php echo e(strtoupper(str_replace('_', ' ', $po->display_status))); ?>

                                </span>
                            </td>
                            <?php if($role !== 'admin'): ?>
                                <td class="inline-actions">
                                    <?php if($po->display_status === 'preparing' && $role === 'manager'): ?>
                                        <form method="POST" action="<?php echo e(route('kc.po.approve', $po->id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="btn btn-primary btn-sm">Approve PO</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if(in_array($po->display_status, ['preparing', 'approved'], true)): ?>
                                        <form method="POST" action="<?php echo e(route('kc.po.receive', $po->id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="btn btn-caramel btn-sm">Mark Received</button>
                                        </form>
                                    <?php elseif($po->display_status === 'received'): ?>
                                        <?php if($role === 'manager'): ?>
                                            <a href="<?php echo e(route('kc.home', ['tab' => 'inventory'])); ?>" class="btn btn-outline btn-sm">Stock-In</a>
                                        <?php else: ?>
                                            <span style="color:var(--muted);font-size:12px;">Awaiting Manager Stock-In</span>
                                        <?php endif; ?>
                                    <?php elseif($po->display_status === 'stocked_in'): ?>
                                        <span style="color:var(--success-ink);font-size:12px;font-weight:700;">Completed</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="<?php echo e($role !== 'admin' ? 7 : 6); ?>">No purchase orders found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($tab === 'reports'): ?>
        <div class="grid-4">
            <div class="card">
                <div class="kpi-label">Orders</div>
                <div class="kpi-val"><?php echo e($reportOrdersCount); ?></div>
            </div>
            <div class="card">
                <div class="kpi-label">Items Sold</div>
                <div class="kpi-val"><?php echo e($reportTotalQty); ?></div>
            </div>
            <div class="card">
                <div class="kpi-label">Cash Tendered</div>
                <div class="kpi-val">&#8369;<?php echo e(number_format($reportTotalPaid, 2)); ?></div>
            </div>
            <div class="card">
                <div class="kpi-label">Total Sales</div>
                <div class="kpi-val">&#8369;<?php echo e(number_format($reportTotalSales, 2)); ?></div>
            </div>
        </div>

        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                <h3 style="margin:0;border:none;padding:0;">Sales Report</h3>
                <div class="inline-actions">
                    <a href="<?php echo e(route('kc.reports.csv', request()->query())); ?>" class="btn btn-outline btn-sm">Export CSV</a>
                    <a href="<?php echo e(route('kc.reports.pdf', request()->query())); ?>" target="_blank" class="btn btn-caramel btn-sm">Print / PDF</a>
                </div>
            </div>

            <form method="GET" action="<?php echo e(route('kc.home')); ?>" class="grid-4" style="margin-bottom:14px;">
                <input type="hidden" name="tab" value="reports">
                <div>
                    <label>Start Date</label>
                    <input type="date" name="start_date" value="<?php echo e($startDate); ?>">
                </div>
                <div>
                    <label>End Date</label>
                    <input type="date" name="end_date" value="<?php echo e($endDate); ?>">
                </div>
                <div>
                    <label>Category</label>
                    <div class="kc-select">
                        <select name="category">
                            <option value="">All Categories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat); ?>" <?php echo e($filterCategory === $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div style="display:flex;align-items:flex-end;gap:6px;">
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    <a href="<?php echo e(route('kc.home', ['tab' => 'reports'])); ?>" class="btn btn-outline btn-sm">Reset</a>
                </div>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Staff</th>
                        <th>Menu Item</th>
                        <th>Category</th>
                        <th>Qty</th>
                        <th>Cash Tendered</th>
                        <th>Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $reportRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $tenderedVal = (float)($r['cash_tendered'] ?? $r['amount_tendered'] ?? 0);
                        ?>
                        <tr>
                            <td><strong><?php echo e($r['order_number']); ?></strong></td>
                            <td><?php echo e($r['date']); ?></td>
                            <td><?php echo e($r['staff_name']); ?></td>
                            <td><?php echo e($r['menu_name']); ?></td>
                            <td><?php echo e($r['category']); ?></td>
                            <td><?php echo e($r['qty']); ?></td>
                            <td><strong>&#8369;<?php echo e(number_format($tenderedVal, 2)); ?></strong></td>
                            <td>&#8369;<?php echo e(number_format((float)$r['line_total'], 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8">No sales records match the selected filters.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($tab === 'audit' && $role === 'admin'): ?>
        <div class="card">
            <h3>Audit Trail (Admin Only)</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Module</th>
                        <th>Action</th>
                        <th>Time</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($log->user_name ?? 'System'); ?></strong></td>
                            <td><span class="badge"><?php echo e(strtoupper($log->user_role ?? ($log->role ?? 'SYSTEM'))); ?></span></td>
                            <td><?php echo e($log->module ?? ($log->section ?? '-')); ?></td>
                            <td><?php echo e($log->action ?? ($log->description ?? '-')); ?></td>
                            <td><?php echo e(optional($log->created_at)->format('M d, Y h:i A') ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5">No audit logs recorded yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>


<div class="modal-backdrop" id="customizeModal" onclick="if(event.target===this) closeCustomizeModal()">
    <div class="modal-box">
        <h3 id="modalItemTitle" style="margin:0 0 12px;">Customize Item</h3>
        <div class="form-row" id="rowSize">
            <label>Size</label>
            <div class="kc-select">
                <select id="optSize">
                    <option value="Regular" data-extra="0">Regular (+&#8369;0.00)</option>
                    <option value="Large" data-extra="15">Large (+&#8369;15.00)</option>
                </select>
            </div>
        </div>
        <div class="form-row" id="rowTemp">
            <label>Temperature</label>
            <div class="kc-select">
                <select id="optTemp">
                    <option value="Iced">Iced</option>
                    <option value="Hot">Hot</option>
                </select>
            </div>
        </div>
        <div class="form-row" id="rowSugar">
            <label>Sweetness / Sugar</label>
            <div class="kc-select">
                <select id="optSugar">
                    <option value="100%">100% Sugar</option>
                    <option value="75%">75% Sugar</option>
                    <option value="50%">50% Sugar</option>
                    <option value="25%">25% Sugar</option>
                </select>
            </div>
        </div>
        <div class="form-row" id="rowAddon">
            <label>Add-on</label>
            <div class="kc-select">
                <select id="optAddon">
                    <option value="" data-price="0">None (+&#8369;0.00)</option>
                    <?php $__currentLoopData = ($addonProducts ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ad['name']); ?>" data-price="<?php echo e($ad['price']); ?>"><?php echo e($ad['name']); ?> (+&#8369;<?php echo e(number_format((float)$ad['price'], 2)); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <label>Quantity</label>
            <input type="number" id="optQty" min="1" value="1">
        </div>
        <div class="form-row">
            <label>Notes (Optional)</label>
            <input type="text" id="optNotes" placeholder="Warmed up, extra napkin, etc.">
        </div>
        <div class="inline-actions" style="justify-content:flex-end;margin-top:14px;">
            <button type="button" class="btn btn-outline btn-sm" onclick="closeCustomizeModal()">Cancel</button>
            <button type="button" class="btn btn-primary btn-sm" onclick="confirmAddToCart()">Add to Cart</button>
        </div>
    </div>
</div>

<script>
    let cart = [];
    let pendingProduct = null;

    function peso(n) {
        return '\u20B1' + Number(n || 0).toFixed(2);
    }

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }

    function todayIsoDate() {
        const now = new Date();
        const y = now.getFullYear();
        const m = String(now.getMonth() + 1).padStart(2, '0');
        const d = String(now.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function enforceMinExpiryDates() {
        const minDate = todayIsoDate();
        document.querySelectorAll('input[type="date"][data-min-today="1"], #expiryInput').forEach(inp => {
            inp.min = minDate;
            inp.addEventListener('change', () => {
                if (inp.value && inp.value < minDate) {
                    inp.setCustomValidity('Expiration date cannot be earlier than today (' + minDate + ').');
                    inp.reportValidity();
                    inp.value = minDate;
                } else {
                    inp.setCustomValidity('');
                }
            });
            inp.addEventListener('input', () => {
                if (inp.value && inp.value.length === 10 && inp.value < minDate) {
                    inp.setCustomValidity('Expiration date cannot be earlier than today (' + minDate + ').');
                } else {
                    inp.setCustomValidity('');
                }
            });
        });
    }

    function toggleCustomCategory(val) {
        const row = document.getElementById('customCategoryRow');
        const customInput = document.getElementById('customCategoryInput');
        const selectEl = document.getElementById('categorySelect');
        if (!row || !customInput || !selectEl) return;

        if (val === '__custom__') {
            row.style.display = 'block';
            customInput.required = true;
            customInput.name = 'category';
            selectEl.removeAttribute('name');
            customInput.focus();
        } else {
            row.style.display = 'none';
            customInput.required = false;
            customInput.removeAttribute('name');
            customInput.value = '';
            selectEl.setAttribute('name', 'category');
        }
    }

    function toggleCustomInvItem(val) {
        const row = document.getElementById('customInvItemRow');
        const customInput = document.getElementById('customInvItemInput');
        const selectEl = document.getElementById('invItemNameSelect');
        if (!row || !customInput || !selectEl) return;

        if (val === '__custom__') {
            row.style.display = 'block';
            customInput.required = true;
            customInput.name = 'item_name';
            selectEl.removeAttribute('name');
            customInput.focus();
        } else {
            row.style.display = 'none';
            customInput.required = false;
            customInput.removeAttribute('name');
            customInput.value = '';
            selectEl.setAttribute('name', 'item_name');
        }
    }

    function toggleCustomBatch(selectId, rowId, inputId) {
        const selectEl = document.getElementById(selectId);
        const rowEl = document.getElementById(rowId);
        const inputEl = document.getElementById(inputId);
        if (!selectEl || !rowEl || !inputEl) return;

        if (selectEl.value === '__custom__') {
            rowEl.style.display = 'block';
            inputEl.name = 'batch_number';
            inputEl.required = true;
            selectEl.removeAttribute('name');
            inputEl.focus();
        } else {
            rowEl.style.display = 'none';
            inputEl.required = false;
            inputEl.removeAttribute('name');
            inputEl.value = '';
            selectEl.setAttribute('name', 'batch_number');
        }
    }

    function isBeverageCategory(category) {
        const c = String(category || '').toLowerCase().trim();
        if (!c) return true;
        const nonDrinkKeywords = ['pastry', 'pastries', 'bakery', 'bread', 'croissant', 'cake', 'food', 'snack', 'snacks', 'merch', 'add-on', 'addons'];
        if (nonDrinkKeywords.some(k => c.includes(k))) return false;
        return true;
    }

    function openCustomizeModal(id, name, price, category = '') {
        const isDrink = isBeverageCategory(category);
        pendingProduct = { id, name, basePrice: Number(price) || 0, isDrink };
        document.getElementById('modalItemTitle').textContent = name + ' — ' + peso(price);

        document.getElementById('rowSize').style.display = isDrink ? 'block' : 'none';
        document.getElementById('rowTemp').style.display = isDrink ? 'block' : 'none';
        document.getElementById('rowSugar').style.display = isDrink ? 'block' : 'none';
        document.getElementById('rowAddon').style.display = isDrink ? 'block' : 'none';

        document.getElementById('optSize').selectedIndex = 0;
        document.getElementById('optTemp').selectedIndex = 0;
        document.getElementById('optSugar').selectedIndex = 0;
        document.getElementById('optAddon').selectedIndex = 0;
        document.getElementById('optQty').value = 1;
        document.getElementById('optNotes').value = '';
        document.getElementById('optNotes').placeholder = isDrink
            ? 'Less ice, oat splash, etc.'
            : 'Warmed up, extra napkin, etc.';
        document.getElementById('customizeModal').classList.add('open');
    }

    function closeCustomizeModal() {
        document.getElementById('customizeModal').classList.remove('open');
        pendingProduct = null;
    }

    function confirmAddToCart() {
        if (!pendingProduct) return;
        const isDrink = pendingProduct.isDrink !== false;
        const sizeEl = document.getElementById('optSize');
        const addonEl = document.getElementById('optAddon');
        const sizeExtra = isDrink ? Number(sizeEl.selectedOptions[0]?.dataset?.extra || 0) : 0;
        const addonPrice = isDrink ? Number(addonEl.selectedOptions[0]?.dataset?.price || 0) : 0;
        const qty = Math.max(1, parseInt(document.getElementById('optQty').value || '1', 10));

        cart.push({
            id: pendingProduct.id,
            name: pendingProduct.name,
            price: pendingProduct.basePrice + sizeExtra,
            addon_price: addonPrice,
            size: isDrink ? sizeEl.value : '',
            temp: isDrink ? document.getElementById('optTemp').value : '',
            sugar: isDrink ? document.getElementById('optSugar').value : '',
            addon: isDrink ? addonEl.value : '',
            notes: document.getElementById('optNotes').value.trim(),
            qty: qty
        });

        closeCustomizeModal();
        renderCart();
    }

    function removeCartItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function renderCart() {
        const tbody = document.getElementById('cartBody');
        const jsonInput = document.getElementById('cartJsonInput');
        if (!tbody || !jsonInput) return;

        jsonInput.value = JSON.stringify(cart);

        if (cart.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" style="color:var(--muted);">Cart is empty.</td></tr>';
            document.getElementById('cartSubtotalText').textContent = peso(0);
            document.getElementById('cartTotalText').textContent = peso(0);
            document.getElementById('cartChangeText').textContent = peso(0);
            return;
        }

        let subtotal = 0;
        tbody.innerHTML = cart.map((item, idx) => {
            const lineTotal = (Number(item.price) + Number(item.addon_price || 0)) * Number(item.qty);
            subtotal += lineTotal;
            const specs = [item.size, item.temp, item.sugar, item.addon ? '+' + item.addon : '', item.notes].filter(Boolean).join(' • ');
            return `<tr>
                <td><strong>${escapeHtml(item.name)}</strong><div style="font-size:11px;color:var(--muted);">${escapeHtml(specs)}</div></td>
                <td>${item.qty}</td>
                <td>${peso(lineTotal)}</td>
                <td><button type="button" class="btn btn-outline btn-sm" onclick="removeCartItem(${idx})">&times;</button></td>
            </tr>`;
        }).join('');

        const discount = Math.max(0, Number(document.getElementById('discountInput')?.value || 0));
        const total = Math.max(0, subtotal - discount);
        const tendered = Number(document.getElementById('tenderedInput')?.value || 0);
        const change = tendered > 0 ? Math.max(0, tendered - total) : 0;

        document.getElementById('cartSubtotalText').textContent = peso(subtotal);
        document.getElementById('cartTotalText').textContent = peso(total);
        document.getElementById('cartChangeText').textContent = peso(change);
    }

    function recalcPoTotal() {
        const checks = document.querySelectorAll('.po-chk');
        const totalInput = document.getElementById('poTotalAmount');
        if (!checks.length || !totalInput) return;

        let sum = 0;
        checks.forEach(chk => {
            const idx = chk.dataset.idx;
            const qty = Math.max(1, Number(document.querySelector(`.po-qty[data-idx="${idx}"]`)?.value || 1));
            const cost = Math.max(0, Number(document.querySelector(`.po-cost[data-idx="${idx}"]`)?.value || 0));
            const subEl = document.getElementById(`poLineSub_${idx}`);
            const lineTotal = chk.checked ? (qty * cost) : 0;
            if (subEl) {
                subEl.textContent = peso(lineTotal);
            }
            if (chk.checked) {
                sum += lineTotal;
            }
        });

        totalInput.value = sum.toFixed(2);
    }

    function toggleExpiryInput() {
        const checked = document.getElementById('perishableCheck')?.checked;
        const row = document.getElementById('expiryRow');
        const inp = document.getElementById('expiryInput');
        if (row) row.style.display = checked ? 'block' : 'none';
        if (inp) {
            inp.required = Boolean(checked);
            if (checked) inp.min = todayIsoDate();
        }
    }

    enforceMinExpiryDates();
    const initialCatSelect = document.getElementById('categorySelect');
    if (initialCatSelect) toggleCustomCategory(initialCatSelect.value);
    const initialInvItemSelect = document.getElementById('invItemNameSelect');
    if (initialInvItemSelect) toggleCustomInvItem(initialInvItemSelect.value);
    toggleCustomBatch('addInvBatchSelect', 'customAddInvBatchRow', 'customAddInvBatchInput');
    toggleCustomBatch('stockInBatchSelect', 'customStockInBatchRow', 'customStockInBatchInput');
    toggleCustomBatch('stockOutBatchSelect', 'customStockOutBatchRow', 'customStockOutBatchInput');
    renderCart();
    recalcPoTotal();
</script>
</body>
</html><?php /**PATH C:\laragon\www\kape-carreto\resources\views/kape-carreto.blade.php ENDPATH**/ ?>