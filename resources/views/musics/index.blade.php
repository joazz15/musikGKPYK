<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Lagu</title>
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
            background: #f8fafc;
            padding: 10px 15px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar h1 {
            font-size: 18px;
            margin: 0;
            color: #000000;
        }

        .navbar a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 6px;
            background: #03083c;
            color: white;
            font-size: 13px;
            margin-left: 5px;
        }

        .navbar .btn-secondary {
            background: #64748b;
        }

        .container {
            max-width: 900px;
            margin: auto;
            padding: 15px;
        }

        h2 {
            margin-bottom: 10px;
            color: #111827;
        }

        .top-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .btn {
            padding: 8px 12px;
            background: #050128;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-secondary {
            background: #64748b;
        }

        .search {
            flex: 1;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            color: #1f2937;
        }

        .card {
            background: #f4f4f4;
            padding: 12px;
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

        .title { font-size: 15px; font-weight: bold; }
        .meta { font-size: 12px; color: #64748b; }

        iframe { width: 100%; height: 180px; border-radius: 8px; margin-top: 8px; }
        audio { width: 100%; margin-top: 10px; }

        .actions {
            margin-top: 8px;
        }

        .actions a, .actions button {
            font-size: 12px;
            color: #3b82f6;
            margin-right: 10px;
            background: none;
            border: none;
            cursor: pointer;
        }

        .lyrics {
            display: none;
            margin-top: 8px;
            background: #e5e7eb;
            padding: 8px;
            border-radius: 6px;
            font-size: 12px;
            white-space: pre-wrap;
            color: #1f2937;
        }

        .edit-form { display: none; margin-top: 10px; }

        .edit-form input, .edit-form textarea {
            width: 100%;
            margin-bottom: 6px;
            padding: 6px;
            border-radius: 5px;
            border: 1px solid #cbd5e1;
            color: #1f2937;
        }

        .edit-form button {
            padding: 6px 10px;
            border-radius: 5px;
            border: none;
            background: #22c55e;
            color: white;
            cursor: pointer;
        }

        .delete-btn { color: #ef4444 !important; }

        .pagination {
            margin-top: 20px;
            text-align: center;
        }

        .pagination a, .pagination span {
            display: inline-block;
            padding: 6px 10px;
            margin: 0 2px;
            border-radius: 5px;
            border: 1px solid #cbd5e1;
            text-decoration: none;
            color: #1f2937;
        }

        .pagination .active {
            background: #22c55e;
            color: white;
            border-color: #22c55e;
        }

        @media (min-width: 768px) {
            iframe { height: 220px; }
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <div class="navbar">
        <h1>🎵 Daftar Lagu</h1>
        <div>
            <a href="/dashboard" class="btn btn-secondary">← Dashboard</a>
            <a href="{{ route('musics.create') }}" class="btn">+ Upload</a>
        </div>
    </div>

<div class="container">

    {{-- SEARCH --}}
    <form method="GET" action="{{ route('musics.index') }}" style="flex:1; display:flex; gap:5px; margin-bottom:15px;">
        <input type="text" name="search" value="{{ request('search') }}" class="search" placeholder="Cari lagu...">
        <button type="submit" class="btn">Cari</button>
    </form>

    {{-- DAFTAR LAGU --}}
    <div id="musicList">
        @foreach ($musics as $music)
        <div class="card music-item">

            <div id="view-{{ $music->id }}">
                <div class="title">{{ $music->title }}</div>
                <div class="meta">Di Upload Oleh {{ $music->user->name ?? '-' }}</div>

                {{-- YOUTUBE --}}
                @if($music->youtube_link)
                    @php
                        preg_match('/(youtu\.be\/|v=)([^&]+)/', $music->youtube_link, $matches);
                        $videoId = $matches[2] ?? null;
                    @endphp
                    @if($videoId)
                        <iframe src="https://www.youtube.com/embed/{{ $videoId }}" allowfullscreen></iframe>
                    @endif
                @endif

                {{-- AUDIO --}}
                @if($music->file)
                    @php $ext = pathinfo($music->file, PATHINFO_EXTENSION); @endphp
                    @if(in_array(strtolower($ext), ['mp3','wav','ogg']))
                        <audio controls>
                            <source src="{{ asset('storage/' . $music->file) }}" type="audio/{{ $ext }}">
                            Browser tidak mendukung audio.
                        </audio>
                    @else
                        <a href="{{ asset('storage/' . $music->file) }}" target="_blank">⬇ Download File</a>
                    @endif
                @endif

                <div class="actions">
                    @if($music->lyrics)
                        <button onclick="toggleLyrics({{ $music->id }})">📄 Lirik</button>
                    @endif
                    <button onclick="toggleEdit({{ $music->id }})">✏ Edit</button>
                    <form action="{{ route('musics.destroy', $music->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" onclick="return confirm('Yakin mau hapus?')">🗑 Delete</button>
                    </form>
                </div>

                @if($music->lyrics)
                <div id="lyrics-{{ $music->id }}" class="lyrics">{{ $music->lyrics }}</div>
                @endif
            </div>

            <div id="edit-{{ $music->id }}" class="edit-form">
                <form action="{{ route('musics.update', $music->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="text" name="title" value="{{ $music->title }}" placeholder="Judul">
                    <input type="text" name="youtube_link" value="{{ $music->youtube_link }}" placeholder="Link YouTube">
                    <textarea name="lyrics" rows="4" placeholder="Lirik">{{ $music->lyrics }}</textarea>
                    <button type="submit">💾 Simpan</button>
                    <button type="button" onclick="toggleEdit({{ $music->id }})">❌ Batal</button>
                </form>
            </div>

        </div>
        @endforeach
    </div>

    {{-- PAGINATION --}}
    <div class="pagination flex flex-wrap justify-center items-center gap-1 mt-6">
        @if ($musics->onFirstPage())
            <span class="px-3 py-1 rounded border border-gray-300 text-gray-400 cursor-not-allowed">Previous</span>
        @else
            <a href="{{ $musics->previousPageUrl() }}" class="px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-green-500 hover:text-white transition">Previous</a>
        @endif

        @foreach ($musics->getUrlRange(1, $musics->lastPage()) as $page => $url)
            @if ($page == $musics->currentPage())
                <span class="px-3 py-1 rounded border border-green-500 bg-green-500 text-white">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-green-500 hover:text-white transition">{{ $page }}</a>
            @endif
        @endforeach

        @if ($musics->hasMorePages())
            <a href="{{ $musics->nextPageUrl() }}" class="px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-green-500 hover:text-white transition">Next</a>
        @else
            <span class="px-3 py-1 rounded border border-gray-300 text-gray-400 cursor-not-allowed">Next</span>
        @endif
    </div>
</div>

<script>
    function toggleLyrics(id) {
        let el = document.getElementById('lyrics-' + id);
        el.style.display = (el.style.display === 'block') ? 'none' : 'block';
    }

    function toggleEdit(id) {
        let view = document.getElementById('view-' + id);
        let edit = document.getElementById('edit-' + id);
        if (edit.style.display === 'block') {
            edit.style.display = 'none';
            view.style.display = 'block';
        } else {
            edit.style.display = 'block';
            view.style.display = 'none';
        }
    }
</script>
</body>
</html>