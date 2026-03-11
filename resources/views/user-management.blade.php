<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --surface-2: #222638;
            --border: #2e3347;
            --accent: #5b7cfa;
            --accent-glow: rgba(91, 124, 250, 0.25);
            --text-primary: #eef0f7;
            --text-secondary: #8b90a8;
            --success: #43c59e;
            --font-display: 'Sora', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text-primary);
            font-family: var(--font-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-image:
                radial-gradient(ellipse at 20% 20%, rgba(91, 124, 250, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 80%, rgba(67, 197, 158, 0.06) 0%, transparent 60%);
        }

        .container {
            width: 100%;
            max-width: 860px;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .header-badge {
            display: inline-block;
            background: var(--accent-glow);
            border: 1px solid rgba(91, 124, 250, 0.4);
            color: var(--accent);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.3rem 0.9rem;
            border-radius: 99px;
            margin-bottom: 1rem;
        }

        .header h1 {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .header h1 span {
            color: var(--accent);
        }

        .header p {
            margin-top: 0.6rem;
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        /* Card wrapper */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0,0,0,0.4);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: var(--surface-2);
            border-bottom: 1px solid var(--border);
        }

        thead th {
            font-family: var(--font-display);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-secondary);
            padding: 1rem 1.4rem;
            text-align: center;
        }

        thead th:first-child {
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.18s ease;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: rgba(91, 124, 250, 0.05);
        }

        tbody td {
            padding: 1rem 1.4rem;
            font-size: 0.9rem;
            text-align: center;
            color: var(--text-primary);
        }

        /* Nama column — left align + avatar style */
        tbody td:first-child {
            text-align: left;
        }

        .name-cell {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--success));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        /* NPM badge */
        .npm-badge {
            display: inline-block;
            background: rgba(91, 124, 250, 0.12);
            border: 1px solid rgba(91, 124, 250, 0.25);
            color: var(--accent);
            font-size: 0.8rem;
            font-weight: 500;
            padding: 0.2rem 0.65rem;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            letter-spacing: 0.04em;
        }

        /* Jurusan chip */
        .jurusan-chip {
            display: inline-block;
            background: rgba(67, 197, 158, 0.1);
            border: 1px solid rgba(67, 197, 158, 0.25);
            color: var(--success);
            font-size: 0.78rem;
            font-weight: 500;
            padding: 0.2rem 0.65rem;
            border-radius: 6px;
        }

        /* Footer count */
        .card-footer {
            background: var(--surface-2);
            border-top: 1px solid var(--border);
            padding: 0.8rem 1.4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-footer span {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .card-footer .dot {
            width: 6px;
            height: 6px;
            background: var(--success);
            border-radius: 50%;
            display: inline-block;
            margin-right: 0.4rem;
            box-shadow: 0 0 6px var(--success);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* Empty state */
        .empty-state {
            padding: 3rem;
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="header">
            <div class="header-badge">&#x25CF; Portal Akademik</div>
            <h1>User <span>Management</span></h1>
            <p>Ini adalah halaman user management mahasiswa</p>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Jurusan</th>
                        <th>Prodi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
    <tr>
        <td>
            <div class="name-cell">
                <div class="avatar">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                {{ $user->name }}
            </div>
        </td>
        <td><span class="npm-badge">{{ $user->npm }}</span></td>
        <td><span class="jurusan-chip">{{ $user->jurusan ?? '-' }}</span></td>
        <td>{{ $user->prodi ?? '-' }}</td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="empty-state">Tidak ada data user yang tersedia.</td>
    </tr>
@endforelse

            <div class="card-footer">
                <span><span class="dot"></span>Live Data</span>
                <span>Total: {{ count($users) }} mahasiswa</span>
            </div>
        </div>

    </div>
</body>
</html>