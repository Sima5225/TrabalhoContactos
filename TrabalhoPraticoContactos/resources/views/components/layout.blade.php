<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --bg: #eef2ff;
            --surface: #ffffff;
            --surface-strong: #f8fafc;
            --border: rgba(148,163,184,.35);
            --text: #0f172a;
            --muted: #475569;
            --primary: #2563eb;
            --primary-strong: #1d4ed8;
            --success: #16a34a;
            --warning: #f59e0b;
            --danger: #dc2626;
            --shadow: 0 30px 60px rgba(15,23,42,.12);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(59,130,246,.12), transparent 30%),
                linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
            color: var(--text);
        }

        a { color: inherit; text-decoration: none; }
        button, a.button { cursor: pointer; }

        .page-shell {
            width: min(1200px, calc(100% - 2rem));
            margin: 0 auto;
            padding: 1rem 0 2rem;
        }

        .navbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
            margin: 1rem auto 2rem;
            background: rgba(255,255,255,.95);
            border: 1px solid rgba(148,163,184,.18);
            border-radius: 1.5rem;
            box-shadow: 0 18px 40px rgba(15,23,42,.08);
            width: min(1200px, calc(100% - 2rem));
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: .02em;
        }

        .navbar-links {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
        }

        .nav-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .85rem 1.15rem;
            border-radius: 999px;
            font-weight: 600;
            color: var(--text);
            background: rgba(15,23,42,.04);
            transition: transform .2s ease, background .2s ease;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(59,130,246,.14);
            color: var(--primary-strong);
            transform: translateY(-1px);
        }

        .main {
            width: 100%;
            padding: 0 0 2rem;
        }

        .page-panel,
        .form-panel {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 2rem;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .page-header {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 2rem;
            border-bottom: 1px solid rgba(148,163,184,.18);
        }

        .page-header h1 {
            margin: 0;
            font-size: clamp(2rem, 2.4vw, 2.6rem);
            line-height: 1.05;
        }

        .page-header p {
            margin: 0;
            color: var(--muted);
            font-size: 1rem;
        }

        .page-actions,
        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: .85rem;
            align-items: center;
        }

        .hero-card {
            background: linear-gradient(145deg, rgba(59,130,246,.12), rgba(14,165,233,.08));
            border: 1px solid rgba(59,130,246,.16);
            border-radius: 1.5rem;
            padding: 1.5rem;
        }

        .content-block {
            padding: 1.5rem 2rem 2rem;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: .5rem;
            margin-bottom: 1rem;
        }

        .field label {
            font-size: .95rem;
            color: var(--muted);
            font-weight: 600;
        }

        .field input,
        .field textarea {
            width: 100%;
            min-height: 44px;
            padding: 1rem 1rem;
            border-radius: 1rem;
            border: 1px solid rgba(148,163,184,.35);
            background: #f8fafc;
            color: var(--text);
            font: inherit;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .field textarea {
            min-height: 10rem;
            resize: vertical;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: var(--primary);
            background: #ffffff;
            outline: none;
            box-shadow: 0 0 0 4px rgba(37,99,235,.12);
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 1rem;
            border-radius: 999px;
            border: 1px solid transparent;
            font-weight: 700;
            transition: transform .2s ease, filter .2s ease;
            text-decoration: none;
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .button-primary {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #ffffff;
            box-shadow: 0 16px 30px rgba(37,99,235,.18);
        }

        .button-secondary {
            background: #f8fafc;
            color: var(--text);
            border-color: rgba(148,163,184,.35);
        }

        .button-warning {
            background: #f59e0b;
            color: #ffffff;
        }

        .button-danger {
            background: #dc2626;
            color: #ffffff;
        }

        .button-sm {
            padding: .6rem 1rem;
            font-size: .95rem;
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: 1rem;
            border: 1px solid transparent;
            margin-bottom: 1.25rem;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-color: #bbf7d0;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 1.25rem;
            border: 1px solid rgba(148,163,184,.18);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        .table th,
        .table td {
            padding: 1rem 1rem;
            border-bottom: 1px solid rgba(148,163,184,.18);
            text-align: left;
        }

        .table th {
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .08em;
            font-size: .75rem;
        }

        .table tbody tr:nth-child(odd) {
            background: rgba(15,23,42,.03);
        }

        .table tbody tr:hover {
            background: rgba(59,130,246,.08);
        }

        .details-grid {
            display: grid;
            gap: 1rem;
            background: var(--surface-strong);
            border: 1px solid rgba(148,163,184,.2);
            border-radius: 1.5rem;
            padding: 1.5rem;
        }

        .detail-row {
            display: grid;
            grid-template-columns: minmax(160px, 220px) 1fr;
            gap: 1rem;
            padding: .9rem 0;
            border-bottom: 1px solid rgba(148,163,184,.12);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 700;
            color: var(--muted);
        }

        .detail-value {
            color: var(--text);
        }

        .empty-state {
            padding: 1.5rem;
            border-radius: 1.5rem;
            background: rgba(59,130,246,.08);
            color: var(--muted);
        }

        @media (min-width: 768px) {
            .page-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }

            .button-group {
                justify-content: flex-end;
            }

            .detail-row {
                grid-template-columns: 220px 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">Gestor de Contactos</div>
        <div class="navbar-links">
            <a class="nav-item active" href="{{ route('contactos.index') }}">Início</a>
            <a class="nav-item" href="{{ route('contactos.create') }}">Novo contacto</a>
        </div>
    </div>

    <main class="page-shell">
        {{ $slot }}
    </main>
</body>
</html>