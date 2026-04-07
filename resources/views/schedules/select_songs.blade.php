<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pilih Lagu</title>

<style>
body { 
    font-family: Arial, sans-serif; 
    background: #ffffff;
    color: #1f2937;
    padding: 15px; 
    margin: 0; 
}

.container { 
    max-width: 700px; 
    margin: auto; 
    padding-bottom: 80px; /* space for fixed button */
}

h2 { 
    margin-bottom: 15px; 
}

.top-bar { 
    display: flex; 
    flex-wrap: wrap; 
    gap: 10px; 
    margin-bottom: 15px; 
}

.btn { 
    padding: 8px 12px; 
    border: none; 
    border-radius: 6px; 
    color: white; 
    text-decoration: none; 
    cursor: pointer; 
    font-size: 14px; 
    transition: background 0.2s;
}

.add { 
    background: #38bdf8; 
}

.add:hover { 
    background: #0ea5e9; 
}

.search { 
    flex: 1; 
    padding: 8px; 
    border-radius: 6px; 
    border: 1px solid #cbd5e1; 
    font-size: 14px; 
    color: #1f2937;
    background: #f9fafb;
}

.card { 
    background: #f3f4f6; 
    padding: 12px; 
    border-radius: 12px; 
    margin-bottom: 10px; 
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.title { 
    font-weight: bold; 
    margin-bottom: 5px; 
    font-size: 15px; 
    color: #1f2937;
}

.audio, iframe { 
    width: 100%; 
    margin-top: 8px; 
    border-radius: 6px; 
}

.actions { 
    margin-top: 8px; 
}

small { 
    color: #ef4444; 
}

@media (min-width: 768px) { 
    iframe { 
        height: 220px; 
    } 
}

/* FIXED SAVE BUTTON */
.fixed-save {
    position: fixed;
    bottom: 15px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 100;
    background: #22c55e;
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
.fixed-save:hover {
    background: #16a34a;
}

/* YOUTUBE THUMBNAIL */
.youtube-preview {
    position: relative; 
    cursor: pointer; 
    margin-top: 8px;
}
.youtube-preview img {
    width: 100%;
    border-radius: 6px;
}
.youtube-preview .play-btn {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
    font-size: 50px;
    color: white;
    text-shadow: 0 0 5px rgba(0,0,0,0.7);
}
</style>
</head>
<body>

<div class="container">
    <h2>🎵 Pilih Lagu</h2>

    <div class="top-bar">
        <a href="{{ route('musics.create') }}" class="btn add">+ Tambah Lagu</a>
        <input type="text" id="search" class="search" placeholder="Cari lagu...">
    </div>

    @php
        $allScheduleSongs = \App\Models\ScheduleSong::where('schedule_id', $scheduleId)->get();
        $userSelectedIds = $allScheduleSongs->where('user_id', auth()->id())->pluck('music_id')->toArray();
        $otherSelectedIds = $allScheduleSongs->where('user_id', '!=', auth()->id())->pluck('music_id')->toArray();
    @endphp

    <form method="POST" action="{{ route('wl.updateSongs', $scheduleId) }}">
    @csrf

    <div id="musicList">
        @foreach($musics as $music)
        @php
            $isChecked = in_array($music->id, $userSelectedIds);
            $isDisabled = in_array($music->id, $otherSelectedIds);
        @endphp

        <div class="card music-item">
            <label>
                <input type="checkbox" name="songs[]" value="{{ $music->id }}"
                    {{ $isChecked ? 'checked' : '' }}
                    {{ $isDisabled ? 'disabled' : '' }}>
                <span class="title">{{ $music->title }}</span>
                @if($isDisabled)
                    <small>(sudah dipilih WL lain)</small>
                @endif
            </label>

            {{-- 🎥 YOUTUBE LAZY LOAD --}}
            @if($music->youtube_link)
                @php
                    preg_match('/(youtu\.be\/|v=)([^&]+)/', $music->youtube_link, $matches);
                    $videoId = $matches[2] ?? null;
                @endphp

                @if($videoId)
                    <div class="youtube-preview" data-id="{{ $videoId }}">
                        <img src="https://img.youtube.com/vi/{{ $videoId }}/hqdefault.jpg" alt="{{ $music->title }}">
                        <div class="play-btn">▶</div>
                    </div>
                @endif
            @endif

            {{-- 🎵 AUDIO FILE --}}
            @if($music->file)
                @php
                    $extension = pathinfo($music->file, PATHINFO_EXTENSION);
                @endphp

                @if(in_array(strtolower($extension), ['mp3','wav','ogg']))
                    <audio class="audio" controls>
                        <source src="{{ asset('storage/' . $music->file) }}" type="audio/{{ $extension }}">
                        Browser tidak mendukung audio.
                    </audio>
                @else
                    <a href="{{ asset('storage/' . $music->file) }}" target="_blank" class="btn">⬇ Download File</a>
                @endif
            @endif
        </div>
        @endforeach
    </div>

    {{-- TOMBOL SIMPAN FIXED --}}
    <button type="submit" class="fixed-save">💾 Simpan Lagu</button>
    </form>
</div>

<script>
// 🔍 LIVE SEARCH
document.getElementById('search').addEventListener('keyup', function() {
    let keyword = this.value.toLowerCase();
    let items = document.querySelectorAll('.music-item');

    items.forEach(item => {
        let text = item.innerText.toLowerCase();
        item.style.display = text.includes(keyword) ? 'block' : 'none';
    });
});

// ▶ YOUTUBE LAZY LOAD
document.querySelectorAll('.youtube-preview').forEach(function(div) {
    div.addEventListener('click', function() {
        const videoId = this.getAttribute('data-id');
        const iframe = document.createElement('iframe');
        iframe.setAttribute('src', 'https://www.youtube.com/embed/' + videoId + '?autoplay=1');
        iframe.setAttribute('frameborder', '0');
        iframe.setAttribute('allow', 'autoplay; encrypted-media');
        iframe.setAttribute('allowfullscreen', '1');
        iframe.style.width = '100%';
        iframe.style.height = '250px';
        this.innerHTML = '';
        this.appendChild(iframe);
    });
});
</script>

</body>
</html>