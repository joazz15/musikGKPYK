<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Lagu</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #ffffff;
    color: #1f2937;
    margin: 0;
    padding: 0;
}

/* NAVBAR */
.navbar {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    background: #f3f3f3;
    padding: 12px 20px;
    color: black;
}
.navbar h1 {
    font-size: 18px;
    margin: 0;
}
.navbar a {
    color: black;
    text-decoration: none;
    margin-left: 10px;
    font-size: 14px;
}
.navbar a:hover {
    text-decoration: underline;
}

/* CONTAINER */
.container {
    max-width: 600px;
    margin: 20px auto;
    padding: 0 15px;
}

/* TITLE */
h2 {
    margin-bottom: 20px;
    color: #111827;
}

/* CARD */
.card {
    background: #f6f6f6;
    padding: 20px;
    border-radius: 16px;
    color: #1f2937;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* FORM */
label {
    font-size: 14px;
    margin-bottom: 5px;
    display: block;
    color: #21262d;
}
input, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #1f2937;
    font-size: 14px;
}
input[type="file"] {
    background: transparent;
}
textarea {
    min-height: 120px;
    resize: vertical;
}

/* BUTTON */
.btn {
    width: 100%;
    padding: 12px;
    background: #b7b7b7;
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s;
}
.btn:hover {
    background: #333333;
    transform: translateY(-1px);
}

/* BACK LINK */
.back {
    display: inline-block;
    margin-bottom: 15px;
    color: #3b82f6;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.2s;
}
.back:hover {
    color: #1d4ed8;
}

/* RESPONSIVE */
@media (min-width: 768px) {
    .card {
        padding: 30px;
    }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>🎵 Upload Lagu</h1>
    <div>
        <a href="{{ route('musics.index') }}">Daftar Lagu</a>
        <a href="/dashboard">Dashboard</a>
    </div>
</div>

<div class="container">
    <a href="{{ route('musics.index') }}" class="back">← Kembali ke daftar lagu</a>

    <div class="card">
        <form method="POST" action="{{ route('musics.store') }}" enctype="multipart/form-data">
            @csrf

            <label>Judul Lagu</label>
            <input type="text" name="title" placeholder="Contoh: Bapa Yang Kekal" required>

            <label>Link YouTube</label>
            <input type="text" name="youtube_link" placeholder="https://youtube.com/...">

            <label>Upload File Aransemen (opsional)</label>
            <input type="file" name="file">

            <label>Lirik</label>
            <textarea name="lyrics" placeholder="Tulis lirik lagu di sini..."></textarea>

            <button type="submit" class="btn">Upload Lagu</button>
        </form>
    </div>
</div>

</body>
</html>