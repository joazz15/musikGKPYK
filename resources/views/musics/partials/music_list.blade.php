@foreach ($musics as $music)
<div class="card music-item">

    <div id="view-{{ $music->id }}">
        <div class="title">{{ $music->title }}</div>
        <div class="meta">Di Upload Oleh {{ $music->user->name ?? '-' }}</div>

        {{-- 🎥 YouTube --}}
        @if($music->youtube_link)
            @php
                preg_match('/(youtu\.be\/|v=)([^&]+)/', $music->youtube_link, $matches);
                $videoId = $matches[2] ?? null;
            @endphp
            @if($videoId)
                <iframe src="https://www.youtube.com/embed/{{ $videoId }}" allowfullscreen></iframe>
            @endif
        @endif

        {{-- 🎵 Audio File --}}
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

{{-- Pagination --}}
<div class="pagination-links">
    {{ $musics->links() }}
</div>