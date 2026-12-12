
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STOCKIFIE - @yield('title')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #263248;
        }

        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #17243b;
            color: white;
            padding: 28px 18px;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #30415f;
            color: white;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
            width: calc(100% - 240px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card p {
            color: #718096;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 28px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #315b9a;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .btn-danger {
            background: #dc5353;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
        }

        th {
            color: #64748b;
            background: #f8fafc;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce2eb;
            border-radius: 7px;
            margin: 8px 0 18px;
        }

        .form-card {
            width: 100%;
            max-width: none;
        }

        .success {
            background: #d9f5e5;
            color: #176b3a;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 180px;
            }

            .main {
                margin-left: 180px;
                width: calc(100% - 180px);
                padding: 20px;
            }

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">STOCKIFIE.</div>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('barang.index') }}">Data Barang</a>
        <a href="{{ route('transaksi.index') }}">Transaksi</a>
        <a href="{{ route('riwayat-stok.index') }}">Riwayat Stok</a>
    </aside>

    <main class="main">
        <div class="header">
            <h1>@yield('heading')</h1>
            <span>Kasir</span>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
