<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jadwal</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #ffffff; /* putih */
    color: #1f2937; /* teks gelap */
    margin: 0;
    padding: 15px;
}

.container {
    max-width: 800px;
    margin: auto;
}

h2 {
    margin-bottom: 10px;
    color: #111827;
}

.top-bar {
    margin-bottom: 15px;
}

.btn {
    display: inline-block;
    padding: 8px 12px;
    background: #22c55e;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    font-size: 13px;
    cursor: pointer;
}

.btn[style*="background:#334155"] {
    background: #64748b; /* abu gelap untuk tombol dashboard */
}

/* card jadwal */
.card {
    background: #f8fafc; /* abu pastel lembut */
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 12px;
    color: #1f2937;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.date {
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 10px;
}

/* roles */
.role {
    display: flex;
    justify-content: space-between;
    padding: 6px 8px;
    background: #e2e8f0; /* abu muda */
    border-radius: 6px;
    margin-bottom: 6px;
    font-size: 13px;
    color: #1f2937;
}

/* warna role */
.drum { border-left: 4px solid #ef4444; }
.bass { border-left: 4px solid #3b82f6; }
.piano { border-left: 4px solid #22c55e; }
.gitar { border-left: 4px solid #f59e0b; }
.filler { border-left: 4px solid #a855f7; }

/* lagu card */
.song-card {
    background: #f1f5f9; /* abu lembut */
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 8px;
    font-size: 14px;
    color: #1f2937;
    border: 1px solid #d1d5db;
    transition: box-shadow 0.2s, transform 0.2s;
}

.song-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0,0,0,0.06);
}

.song-actions {
    margin-top: 6px;
}

.song-actions button {
    font-size: 12px;
    color: #3b82f6;
    background: none;
    border: none;
    cursor: pointer;
    margin-right: 8px;
}

/* preview area */
.preview {
    display: none;
    margin-top: 6px;
}

.preview iframe, .preview audio {
    width: 100%;
    border-radius: 6px;
    margin-top: 4px;
}

/* lirik */
.lyrics {
    display: none;
    margin-top: 4px;
    padding: 6px;
    background: #e5e7eb; /* abu pastel */
    border-radius: 6px;
    font-size: 13px;
    white-space: pre-wrap;
    color: #1f2937;
}

/* desktop grid */
@media (min-width: 600px) {
    .roles {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
}
</style>
</head>
<body>

<div class="container">
<h2>📅 Jadwal Pelayanan</h2>

<div class="top-bar">
    <a href="/dashboard" class="btn" style="background:#334155;">← Dashboard</a>

    {{-- 🔒 HANYA KOORDINATOR MUSIK --}}
    @if(auth()->check() && auth()->user()->role === 'koordinator_musik')
        <a href="{{ route('schedules.create') }}" class="btn">+ Buat Jadwal</a>
    @endif
</div>

@foreach($schedules as $s)
<div class="card">

    <div class="date">
        {{ \Carbon\Carbon::parse($s->date)->translatedFormat('l, d M Y') }}
    </div>

    <div class="roles">
        @foreach($s->assignments as $a)
        <div class="role {{ $a->role }}">
            <span>
                @if($a->role == 'drum') 🥁 Drum
                @elseif($a->role == 'bass') 🎸 Bass
                @elseif($a->role == 'piano') 🎹 Piano
                @elseif($a->role == 'gitar') 🎸 Gitar
                @elseif($a->role == 'filler') 🎧 Filler
                @endif
            </span>
            <span>{{ $a->name }}</span>
        </div>
        @endforeach
    </div>

    {{-- 🔹 TOMBOL WL --}}
    @if(auth()->check() && auth()->user()->role === 'wl')
        <a href="{{ route('wl.select', $s->id) }}" 
           class="btn" 
           style="background:#f59e0b; margin-top:8px; display:inline-block;">
           🎤 Saya WL di Tanggal ini
        </a>
    @endif

    {{-- 🎵 LIST LAGU --}}
    @php
        $songs = \App\Models\ScheduleSong::where('schedule_id', $s->id)
                    ->with(['music', 'user'])
                    ->get()
                    ->groupBy('music_id');
    @endphp

    @if($songs->count() > 0)
    <div class="songs" style="margin-top:10px;">
        <strong>List lagu Praise and Worship "{{ \Carbon\Carbon::parse($s->date)->translatedFormat('l, d M Y') }}":</strong>

        @foreach($songs as $musicId => $songGroup)
            @php
                $music = $songGroup->first()->music;
                $addedBy = $songGroup->pluck('user.name')->filter()->implode(', ');
                $videoId = null;
                if($music && $music->youtube_link){
                    preg_match('/(youtu\.be\/|v=)([^&]+)/', $music->youtube_link, $matches);
                    $videoId = $matches[2] ?? null;
                }
                $ext = $music->file ? pathinfo($music->file, PATHINFO_EXTENSION) : null;
            @endphp

            <div class="song-card">
                {{ $music->title ?? 'Judul Tidak Ditemukan' }}
                <div style="font-size:12px; color:#6b7280;">Dipilih oleh {{ $addedBy }}</div>

                <div class="song-actions">
                    @if($videoId)
                    <button onclick="togglePreview('yt-{{ $musicId }}')">▶ YouTube</button>
                    @endif

                    @if($music->file && in_array(strtolower($ext), ['mp3','wav','ogg']))
                    <button onclick="togglePreview('audio-{{ $musicId }}')">🎵 Audio</button>
                    @endif

                    @if($music->lyrics)
                    <button onclick="togglePreview('lyrics-{{ $musicId }}')">📄 Lirik</button>
                    @endif
                </div>

                @if($videoId)
                <div id="yt-{{ $musicId }}" class="preview">
                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" allowfullscreen></iframe>
                </div>
                @endif

                @if($music->file && in_array(strtolower($ext), ['mp3','wav','ogg']))
                <div id="audio-{{ $musicId }}" class="preview">
                    <audio controls>
                        <source src="{{ asset('storage/' . $music->file) }}" type="audio/{{ $ext }}">
                        Browser tidak mendukung audio.
                    </audio>
                </div>
                @endif

                @if($music->lyrics)
                <div id="lyrics-{{ $musicId }}" class="lyrics">
                    {{ $music->lyrics }}
                </div>
                @endif
            </div>
        @endforeach

    </div>
    @endif

</div>
@endforeach

</div>

<script>
function togglePreview(id){
    const el = document.getElementById(id);
    el.style.display = (el.style.display === 'block') ? 'none' : 'block';
}
</script>

</body>
</html>