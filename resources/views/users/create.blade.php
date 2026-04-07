<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            margin: 0;
            padding: 15px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        h2 {
            margin-bottom: 15px;
        }

        .card {
            background: #1e293b;
            padding: 15px;
            border-radius: 10px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
            border: none;
            background: #0f172a;
            color: white;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #22c55e;
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
        }

        .top-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .back {
            background: #334155;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <a href="/dashboard" class="back">← Dashboard</a>
        <a href="{{ route('users.index') }}" class="back">👥 Users</a>
    </div>

    <h2>Tambah User</h2>

    <div class="card">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <input type="text" name="name" placeholder="Nama" required>
            <input type="text" name="phone" placeholder="No HP">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <select name="role">
                <option value="admin">Admin</option>
                <option value="koordinator_musik">Koordinator Musik</option>
                <option value="pelayan_musik">Pelayan Musik</option>
                <option value="wl">WL</option>
                <option value="koordinator_lain">Koordinator Lain</option>
            </select>

            <button type="submit" class="btn">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>