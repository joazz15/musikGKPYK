<!DOCTYPE html>
<html lang="id">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buat Jadwal</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #ffffff; /* ubah jadi putih */
    color: #1e293b; /* teks gelap */
    margin:0;
    padding:15px;
}

.container {
    max-width:600px;
    margin:auto;
}

h2 {
    font-size:20px;
    margin-bottom:15px;
    color:#1e293b; /* teks header gelap */
}

.card {
    background:#f1f5f9; /* kartu sedikit abu-abu terang */
    padding:18px;
    border-radius:12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1); /* shadow lebih lembut */
}

input, select {
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border-radius:8px;
    border:1px solid #cbd5e1; /* border tipis */
    font-size:14px;
    background:#ffffff; /* putih */
    color:#1e293b; /* teks gelap */
}

input:focus, select:focus {
    outline:2px solid #22c55e;
}

.btn {
    width:100%;
    padding:12px;
    background:#22c55e;
    border:none;
    border-radius:10px;
    color:white;
    font-size:15px;
    font-weight:bold;
    margin-top:5px;
    cursor:pointer;
}

.btn:active {
    transform: scale(0.98);
}

.back {
    display:inline-block;
    margin-bottom:15px;
    color:#3b82f6; /* biru untuk link */
    font-size:14px;
    text-decoration:none;
}

label {
    font-size:13px;
    color:#475569; /* label gelap */
    margin-bottom:4px;
    display:block;
}

/* RESPONSIVE GRID */
@media (min-width: 600px) {
    .grid {
        display:grid;
        grid-template-columns: 1fr 1fr;
        gap:10px;
    }

    .full {
        grid-column: span 2;
    }
}
</style>
</head>
<body>

<div class="container">
<a href="/dashboard" class="back">← Dashboard</a>

<h2>📅 Buat Jadwal Pelayanan</h2>

<div class="card">
<form method="POST" action="{{ route('schedules.store') }}">
@csrf

<div class="grid">

<div class="full">
<label>Tanggal</label>
<input type="date" name="date" required>
</div>

<div>
<label>🥁 Drum</label>
<select name="drum">
<option value="">-- Pilih Pemusik --</option>
@foreach($users as $u)
<option value="{{ $u->id }}">{{ $u->name }}</option>
@endforeach
</select>
</div>

<div>
<label>🎸 Bass</label>
<select name="bass">
<option value="">-- Pilih Pemusik --</option>
@foreach($users as $u)
<option value="{{ $u->id }}">{{ $u->name }}</option>
@endforeach
</select>
</div>

<div>
<label>🎹 Piano</label>
<select name="piano">
<option value="">-- Pilih Pemusik --</option>
@foreach($users as $u)
<option value="{{ $u->id }}">{{ $u->name }}</option>
@endforeach
</select>
</div>

<div>
<label>🎸 Gitar</label>
<select name="gitar">
<option value="">-- Pilih Pemusik --</option>
@foreach($users as $u)
<option value="{{ $u->id }}">{{ $u->name }}</option>
@endforeach
</select>
</div>

<div class="full">
<label>🎧 Filler</label>
<select name="filler">
<option value="">-- Pilih Pemusik --</option>
@foreach($users as $u)
<option value="{{ $u->id }}">{{ $u->name }}</option>
@endforeach
</select>
</div>

</div>

<button class="btn">Simpan Jadwal</button>

</form>
</div>
</div>

</body>
</html>