<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Daftar Tugas') | Daftar Tugas</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --bg: #f3f4f6;
            --card: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --border: #e5e7eb;
            --danger: #dc2626;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --warning-bg: #fef3c7;
            --warning-text: #92400e;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .navbar {
            background: var(--primary);
            color: #fff;
            padding: 16px 0;
            margin-bottom: 24px;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.15rem;
        }

        main { padding-bottom: 48px; }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: var(--success-bg);
            color: var(--success-text);
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 12px;
        }

        /* Tombol */
        .btn {
            display: inline-block;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            line-height: 1.2;
        }

        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }

        .btn-light {
            background: #fff;
            color: var(--text);
            border-color: var(--border);
        }
        .btn-light:hover { background: var(--bg); }

        .btn-danger { background: #fff; color: var(--danger); border-color: #fecaca; }
        .btn-danger:hover { background: #fef2f2; }

        .btn-sm { padding: 6px 12px; font-size: 0.85rem; }

        /* Daftar tugas */
        .task-title {
            margin: 0 0 4px;
            font-size: 1.1rem;
        }

        .task-desc {
            margin: 0 0 12px;
            color: var(--muted);
            white-space: pre-line;
        }

        .task-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 0.8rem;
            background: var(--bg);
            color: var(--muted);
        }

        .badge-done { background: var(--success-bg); color: var(--success-text); }
        .badge-late { background: var(--warning-bg); color: var(--warning-text); }

        .task-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .task-done .task-title {
            text-decoration: line-through;
            color: var(--muted);
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 40px 20px;
        }

        /* Form */
        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
            background: #fff;
            color: var(--text);
        }

        .form-control:focus {
            outline: 2px solid var(--primary);
            outline-offset: 1px;
            border-color: var(--primary);
        }

        .form-control.is-invalid { border-color: var(--danger); }

        .error-text {
            margin: 6px 0 0;
            color: var(--danger);
            font-size: 0.875rem;
        }

        .form-actions {
            display: flex;
            gap: 10px;
        }

        /* Layar HP */
        @media (max-width: 520px) {
            .page-header { flex-direction: column; align-items: stretch; }
            .page-header .btn { text-align: center; }
            .form-actions { flex-direction: column-reverse; }
            .form-actions .btn { text-align: center; width: 100%; }
            .card { padding: 16px; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('tasks.index') }}">Daftar Tugas</a>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>