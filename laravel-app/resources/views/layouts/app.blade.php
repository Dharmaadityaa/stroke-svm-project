<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>StrokeSVM</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e8f0fe;
            color: #0f172a;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            padding: 24px 16px;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu a {
            display: block;
            padding: 14px 16px;
            margin-bottom: 10px;
            color: #64748b;
            text-decoration: none;
            border-radius: 10px;
        }

        .menu a.active,
        .menu a:hover {
            background: #eff6ff;
            color: #1e40af;
        }

        .content {
            margin-left: 260px;
            padding: 36px;
        }

        .page-title {
            font-size: 34px;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        label {
            display: block;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            color: #0f172a;
            margin-bottom: 18px;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #1e40af;
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .result {
            margin-top: 24px;
            border-left: 5px solid #1e40af;
        }

        .result h2 {
            margin-top: 0;
        }

        .badge {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1e40af;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">🍓 StrokeSVM</div>

    <div class="menu">
        <a href="{{ route('prediksi.index') }}"
           class="{{ request()->routeIs('prediksi.*') ? 'active' : '' }}">
            🔬 Prediksi Baru
        </a>

        <a href="{{ route('dataset.index') }}"
           class="{{ request()->routeIs('dataset.*') ? 'active' : '' }}">
            🗂 Dataset
        </a>
    </div>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>