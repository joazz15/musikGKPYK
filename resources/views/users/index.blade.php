<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User</title>

    <style>
body {
    font-family: Arial, sans-serif;
    background: #ffffff; /* putih */
    color: #1f2937; /* teks gelap */
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 1000px;
    margin: auto;
}

h2 {
    margin-bottom: 15px;
    color: #111827;
}

.top-bar {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.btn {
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    font-size: 14px;
}

.btn-add {
    background: #22c55e; /* hijau */
}

.btn-back {
    background: #64748b; /* abu gelap */
}

.card {
    background: #f9fafb; /* abu very light, lembut */
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 12px;
    color: #1f2937;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08); /* bayangan lembut */
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.name {
    font-size: 16px;
    font-weight: bold;
}

.meta {
    font-size: 13px;
    color: #4b5563; /* abu gelap */
    margin: 5px 0;
}

.role {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 12px;
    background: #e5e7eb; /* abu lembut */
    color: #1f2937;
}

.actions {
    margin-top: 10px;
}

.actions a, .actions button {
    font-size: 13px;
    margin-right: 10px;
    color: #3b82f6; /* biru terang */
    background: none;
    border: none;
    cursor: pointer;
}

.delete {
    color: #ef4444;
}

@media (min-width: 768px) {
    .grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
}
    </style>
</head>
<body>

<div class="container">
    <h2>Manajemen User</h2>

    <div class="top-bar">
        <div>
            <a href="/dashboard" class="btn btn-back">← Dashboard</a>
            <a href="{{ route('users.create') }}" class="btn btn-add">+ Tambah User</a>
        </div>
    </div>

    <div class="grid">
        @foreach ($users as $user)
            <div class="card">
                <div class="name">{{ $user->name }}</div>

                <div class="meta">
                    {{ $user->email }} <br>
                    {{ $user->phone ?? '-' }}
                </div>

                <div class="role">
                    {{ strtoupper(str_replace('_', ' ', $user->role)) }}
                </div>

                <div class="actions">
                    <a href="{{ route('users.edit', $user->id) }}">Edit</a>

                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete" onclick="return confirm('Yakin hapus user ini?')">
                            🗑 Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>