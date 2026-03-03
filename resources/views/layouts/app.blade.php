<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Canteen IMS')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #faf7f2;
            --warm-white: #fff9f2;
            --brown-dark: #2c1a0e;
            --brown: #5c3d2e;
            --brown-light: #8b6355;
            --orange: #e8703a;
            --orange-light: #f59c6b;
            --green: #4a7c59;
            --green-light: #6aad80;
            --border: #e8ddd4;
            --shadow: rgba(44,26,14,0.08);
            --text: #2c1a0e;
            --muted: #9c8478;
        }

        body {
            background: var(--cream);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
        }

        /* Sidebar */
        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 240px;
            background: var(--brown-dark);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            top: 0; left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: #fff;
            line-height: 1.2;
        }

        .sidebar-brand p {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.4);
            margin-top: 0.3rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .sidebar-label {
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: rgba(255,255,255,0.3);
            margin-bottom: 0.5rem;
            padding: 0 0.75rem;
        }

        .sidebar nav { display: flex; flex-direction: column; gap: 0.25rem; }

        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            border-radius: 8px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar nav a:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }

        .sidebar nav a.active {
            background: var(--orange);
            color: #fff;
        }

        .sidebar nav a .icon {
            width: 18px;
            text-align: center;
            font-size: 1rem;
        }

        .sidebar-cta {
            margin-top: auto;
        }

        .sidebar-cta a {
            display: block;
            background: var(--orange);
            color: #fff;
            text-align: center;
            padding: 0.85rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .sidebar-cta a:hover {
            background: var(--orange-light);
            transform: translateY(-1px);
        }

        /* Main content */
        .main {
            margin-left: 240px;
            flex: 1;
            padding: 2.5rem;
            max-width: calc(100% - 240px);
        }

        /* Top bar */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: var(--brown-dark);
        }

        .page-title span { color: var(--orange); }

        /* Stat cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 80px; height: 80px;
            border-radius: 0 14px 0 80px;
            background: var(--cream);
        }

        .stat-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            margin-bottom: 0.75rem;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--brown-dark);
            line-height: 1;
        }

        .stat-icon {
            position: absolute;
            top: 1.25rem; right: 1.25rem;
            font-size: 1.5rem;
            opacity: 0.5;
        }

        /* Table card */
        .table-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 12px var(--shadow);
        }

        .table-card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card-header h2 {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--brown-dark);
        }

        table { width: 100%; border-collapse: collapse; }

        th {
            background: var(--warm-white);
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            padding: 0.9rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 1rem 1.5rem;
            font-size: 0.875rem;
            border-bottom: 1px solid #f5ede6;
            color: var(--text);
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr { transition: background 0.15s; }
        tbody tr:hover { background: var(--warm-white); }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.3rem 0.8rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-green {
            background: rgba(74,124,89,0.1);
            color: var(--green);
            border: 1px solid rgba(74,124,89,0.2);
        }

        .badge-orange {
            background: rgba(232,112,58,0.1);
            color: var(--orange);
            border: 1px solid rgba(232,112,58,0.2);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 1.1rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .btn-primary {
            background: var(--orange);
            color: #fff;
        }

        .btn-primary:hover {
            background: #d4622e;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(232,112,58,0.35);
        }

        .btn-ghost {
            background: transparent;
            color: var(--brown-light);
            border: 1px solid var(--border);
        }

        .btn-ghost:hover {
            background: var(--warm-white);
            color: var(--brown-dark);
        }

        .btn-sm { padding: 0.4rem 0.85rem; font-size: 0.78rem; }

        /* Alerts */
        .alert {
            padding: 0.9rem 1.25rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(74,124,89,0.08);
            border: 1px solid rgba(74,124,89,0.25);
            color: var(--green);
        }

        .alert-error {
            background: rgba(232,112,58,0.08);
            border: 1px solid rgba(232,112,58,0.25);
            color: var(--orange);
        }

        .alert-error ul { padding-left: 1.2rem; margin-top: 0.4rem; }
        .alert-error li { margin-top: 0.25rem; font-size: 0.85rem; }

        /* Detail layout */
        .detail-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 1.5rem;
        }

        .info-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 12px var(--shadow);
            height: fit-content;
        }

        .info-card-header {
            background: var(--brown-dark);
            padding: 1.5rem;
            color: #fff;
        }

        .info-card-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
        }

        .info-card-header p {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.5);
            margin-top: 0.2rem;
        }

        .info-body { padding: 1rem; }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0.5rem;
            border-bottom: 1px solid #f5ede6;
            font-size: 0.85rem;
        }

        .info-row:last-child { border-bottom: none; }
        .info-label { color: var(--muted); font-size: 0.78rem; }
        .info-value { font-weight: 600; color: var(--brown-dark); font-size: 0.85rem; word-break: break-all; }

        /* Form */
        .form-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 12px var(--shadow);
            max-width: 580px;
        }

        .form-card-header {
            background: var(--warm-white);
            padding: 1.25rem 1.75rem;
            border-bottom: 1px solid var(--border);
        }

        .form-card-header h2 {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--brown-dark);
        }

        .form-body { padding: 1.75rem; }

        .form-group { margin-bottom: 1.25rem; }

        label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            margin-bottom: 0.5rem;
        }

        input, select {
            width: 100%;
            background: var(--warm-white);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: var(--text);
            font-size: 0.9rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.2s;
            outline: none;
        }

        input:focus, select:focus {
            border-color: var(--orange);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(232,112,58,0.1);
        }

        .form-actions {
            display: flex;
            gap: 0.75rem;
            padding-top: 0.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--muted);
            font-size: 0.875rem;
        }

        .empty-state-icon {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            opacity: 0.4;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }

        .back-link:hover { color: var(--orange); }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: var(--brown-dark);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h1>🍱 Canteen IMS</h1>
            <p>Inventory Management</p>
        </div>

        <div class="sidebar-label">Menu</div>
        <nav>
            <a href="{{ route('products.index') }}" class="{{ request()->is('products*') ? 'active' : '' }}">
                <span class="icon">📦</span> Products
            </a>
            <a href="{{ route('suppliers.index') }}" class="{{ request()->is('suppliers*') ? 'active' : '' }}">
                <span class="icon">🏭</span> Suppliers
            </a>
        </nav>

        <div class="sidebar-cta">
            <a href="{{ route('stock_entries.create') }}">+ New Stock Entry</a>
        </div>
    </aside>

    <!-- Main -->
    <main class="main">
        @yield('content')
    </main>
</div>
</body>
</html>