<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Rotasi Staff') ?> — HR System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #0e0f11;
            --bg2:        #14161a;
            --bg3:        #1c1e24;
            --border:     #2a2d35;
            --border-lt:  #353840;
            --text:       #e8e9ec;
            --text-soft:  #9aa0b0;
            --text-mute:  #555c6e;
            --gold:       #d4a843;
            --gold-dk:    #b8892e;
            --gold-lt:    rgba(212,168,67,.12);
            --green:      #3dba78;
            --green-lt:   rgba(61,186,120,.12);
            --red:        #e05c5c;
            --red-lt:     rgba(224,92,92,.12);
            --blue:       #5b8def;
            --blue-lt:    rgba(91,141,239,.12);
            --radius:     8px;
            --shadow:     0 4px 24px rgba(0,0,0,.4);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Manrope', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 230px;
            min-height: 100vh;
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
        }
        .sidebar-brand {
            padding: 28px 24px 24px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-brand .logo {
            font-family: 'Space Mono', monospace;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--gold);
        }
        .sidebar-brand .sub {
            font-size: .72rem;
            color: var(--text-mute);
            margin-top: 3px;
        }
        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }
        .nav-section {
            font-family: 'Space Mono', monospace;
            font-size: .6rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--text-mute);
            padding: 16px 12px 8px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius);
            color: var(--text-soft);
            text-decoration: none;
            font-size: .85rem;
            font-weight: 500;
            transition: all .15s;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--bg3); color: var(--text); }
        .nav-item.active { background: var(--gold-lt); color: var(--gold); }
        .nav-item .icon { font-size: 1rem; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            font-size: .72rem;
            color: var(--text-mute);
        }

        /* ── MAIN ── */
        .main-wrap {
            margin-left: 230px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            height: 60px;
            display: flex;
            align-items: center;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .topbar-title {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text);
        }
        .topbar-spacer { flex: 1; }
        .topbar-badge {
            font-family: 'Space Mono', monospace;
            font-size: .65rem;
            color: var(--text-mute);
            border: 1px solid var(--border);
            padding: 4px 10px;
            border-radius: 100px;
        }

        /* ── CONTENT ── */
        .content {
            padding: 36px 40px 72px;
            flex: 1;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            margin-bottom: 32px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .page-header-left .eyebrow {
            font-family: 'Space Mono', monospace;
            font-size: .65rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
        }
        .page-header-left h1 {
            font-size: 1.9rem;
            font-weight: 800;
            letter-spacing: -.5px;
            line-height: 1.1;
        }
        .page-header-left p {
            margin-top: 6px;
            font-size: .85rem;
            color: var(--text-soft);
        }

        /* ── STATS GRID ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .stat-icon.gold { background: var(--gold-lt); }
        .stat-icon.green { background: var(--green-lt); }
        .stat-icon.blue { background: var(--blue-lt); }
        .stat-num {
            font-family: 'Space Mono', monospace;
            font-size: 1.7rem;
            font-weight: 700;
            line-height: 1;
        }
        .stat-num.gold { color: var(--gold); }
        .stat-num.green { color: var(--green); }
        .stat-num.blue { color: var(--blue); }
        .stat-label {
            font-size: .78rem;
            color: var(--text-mute);
            margin-top: 4px;
        }

        /* ── CARD ── */
        .card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
        }
        .card-title {
            font-family: 'Space Mono', monospace;
            font-size: .78rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-soft);
        }

        /* ── TABLE ── */
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 12px 20px;
            text-align: left;
            font-family: 'Space Mono', monospace;
            font-size: .62rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--text-mute);
            border-bottom: 1px solid var(--border);
            background: var(--bg);
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background .12s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--bg3); }
        tbody td {
            padding: 15px 20px;
            font-size: .875rem;
            color: var(--text-soft);
            vertical-align: middle;
        }
        .td-name { color: var(--text); font-weight: 600; }

        /* ── AVATAR ── */
        .avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--bg3);
            border: 1px solid var(--border-lt);
            color: var(--gold);
            font-family: 'Space Mono', monospace;
            font-size: .65rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .name-cell { display: flex; align-items: center; gap: 10px; }

        /* ── BADGES ── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .02em;
        }
        .badge-dept { background: var(--blue-lt); color: var(--blue); }
        .badge-pos  { background: var(--gold-lt);  color: var(--gold); }
        .badge-aktif   { background: var(--green-lt); color: var(--green); }
        .badge-selesai { background: var(--border); color: var(--text-mute); }
        .badge-dijadwalkan { background: var(--blue-lt); color: var(--blue); }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: var(--radius);
            font-family: 'Manrope', sans-serif;
            font-size: .82rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .16s;
            line-height: 1;
        }
        .btn-gold {
            background: var(--gold);
            color: var(--bg);
        }
        .btn-gold:hover { background: var(--gold-dk); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(212,168,67,.3); }
        .btn-ghost {
            background: transparent;
            color: var(--text-soft);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: var(--bg3); color: var(--text); }
        .btn-sm { padding: 6px 12px; font-size: .78rem; }
        .btn-edit { background: var(--blue-lt); color: var(--blue); border: 1px solid rgba(91,141,239,.2); }
        .btn-edit:hover { background: rgba(91,141,239,.22); }
        .btn-danger { background: var(--red-lt); color: var(--red); border: 1px solid rgba(224,92,92,.2); }
        .btn-danger:hover { background: rgba(224,92,92,.22); }
        .btn-complete { background: var(--green-lt); color: var(--green); border: 1px solid rgba(61,186,120,.2); }
        .btn-complete:hover { background: rgba(61,186,120,.22); }
        .actions-cell { display: flex; gap: 6px; flex-wrap: wrap; }

        /* ── FORM ── */
        .form-wrap { padding: 32px 36px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-grid .full { grid-column: 1 / -1; }
        .form-group { margin-bottom: 0; }
        .form-group label {
            display: block;
            font-family: 'Space Mono', monospace;
            font-size: .62rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--text-mute);
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-family: 'Manrope', sans-serif;
            font-size: .88rem;
            color: var(--text);
            outline: none;
            transition: border-color .16s, box-shadow .16s;
            appearance: none;
        }
        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212,168,67,.15);
        }
        .form-control option { background: var(--bg2); }
        textarea.form-control { resize: vertical; min-height: 90px; }
        .form-actions { display: flex; gap: 10px; margin-top: 28px; padding-top: 24px; border-top: 1px solid var(--border); }

        /* ── EMPTY ── */
        .empty-state { text-align: center; padding: 60px 24px; }
        .empty-state .eicon { font-size: 2.5rem; opacity: .2; display: block; margin-bottom: 14px; }
        .empty-state h3 { font-size: 1rem; color: var(--text-soft); margin-bottom: 4px; }
        .empty-state p { font-size: .82rem; color: var(--text-mute); }

        /* ── FLASH ── */
        .flash {
            padding: 12px 18px;
            border-radius: var(--radius);
            margin-bottom: 24px;
            font-size: .85rem;
            font-weight: 500;
            display: flex; align-items: center; gap: 10px;
        }
        .flash-success { background: var(--green-lt); color: var(--green); border: 1px solid rgba(61,186,120,.25); }
        .flash-error   { background: var(--red-lt);   color: var(--red);   border: 1px solid rgba(224,92,92,.25); }

        /* ── DIVIDER ── */
        .section-gap { margin-top: 32px; }

        /* ── HISTORY TIMELINE ── */
        .timeline { padding: 8px 0; }
        .tl-item {
            display: flex;
            gap: 16px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            transition: background .12s;
        }
        .tl-item:last-child { border-bottom: none; }
        .tl-item:hover { background: var(--bg3); }
        .tl-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            background: var(--border-lt);
            flex-shrink: 0;
            margin-top: 5px;
        }
        .tl-dot.aktif { background: var(--green); box-shadow: 0 0 8px var(--green); }
        .tl-dot.selesai { background: var(--text-mute); }
        .tl-dot.dijadwalkan { background: var(--blue); }
        .tl-body { flex: 1; }
        .tl-name { font-weight: 700; font-size: .9rem; color: var(--text); }
        .tl-meta { font-size: .78rem; color: var(--text-mute); margin-top: 3px; }
        .tl-right { text-align: right; font-size: .78rem; color: var(--text-mute); white-space: nowrap; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="logo">HR · System</div>
        <div class="sub">Rotasi Staff v1.0</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Menu Utama</div>
        <a href="/rotasi_app/index.php" class="nav-item <?= (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : '' ?>">
            <span class="icon">⊞</span> Dashboard
        </a>
        <a href="/rotasi_app/views/staff_list.php" class="nav-item <?= (basename($_SERVER['PHP_SELF']) === 'staff_list.php') ? 'active' : '' ?>">
            <span class="icon">◈</span> Data Staff
        </a>
        <div class="nav-section">Rotasi</div>
        <a href="/rotasi_app/views/rotasi_list.php" class="nav-item <?= (basename($_SERVER['PHP_SELF']) === 'rotasi_list.php') ? 'active' : '' ?>">
            <span class="icon">⇄</span> Jadwal Rotasi
        </a>
        <a href="/rotasi_app/views/rotasi_history.php" class="nav-item <?= (basename($_SERVER['PHP_SELF']) === 'rotasi_history.php') ? 'active' : '' ?>">
            <span class="icon">◷</span> Riwayat Rotasi
        </a>
    </nav>
    <div class="sidebar-footer">
        &copy; <?= date('Y') ?> HR Management
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrap">
<div class="topbar">
    <span class="topbar-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></span>
    <span class="topbar-spacer"></span>
    <span class="topbar-badge"><?= date('d M Y') ?></span>
</div>
<div class="content">
