<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    /**
     * Tampilkan daftar lagu dengan pagination 6 per halaman
     */
    public function index(Request $request)
    {
        // Mulai query
        $query = Music::with('user')->orderBy('created_at', 'desc');

        // Jika ada search
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('lyrics', 'like', "%{$keyword}%");
            });
        }

        // Pagination 6 lagu per halaman
        $musics = $query->paginate(6)->withQueryString(); // menjaga query search

        // Kirim ke view tanpa memanggil get()
        return view('musics.index', compact('musics'));
    }

    /**
     * Tampilkan form upload lagu
     */
    public function create()
    {
        return view('musics.create');
    }

    /**
     * Simpan lagu baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'youtube_link' => 'nullable|string',
            'lyrics' => 'nullable|string',
            'file' => 'nullable|file|mimes:mp3,wav,ogg'
        ]);

        $filePath = $request->file('file') 
            ? $request->file('file')->store('musics', 'public') 
            : null;

        Music::create([
            'title' => $request->title,
            'youtube_link' => $request->youtube_link,
            'file' => $filePath,
            'lyrics' => $request->lyrics,
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()->route('musics.index')->with('success', 'Lagu berhasil ditambahkan');
    }

    /**
     * Update lagu
     */
    public function update(Request $request, $id)
    {
        $music = Music::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'youtube_link' => 'nullable|string',
            'lyrics' => 'nullable|string',
        ]);

        $music->update([
            'title' => $request->title,
            'youtube_link' => $request->youtube_link,
            'lyrics' => $request->lyrics,
        ]);

        return redirect()->back()->with('success', 'Lagu berhasil diupdate');
    }

    /**
     * Hapus lagu
     */
    public function destroy($id)
    {
        $music = Music::findOrFail($id);

        if ($music->file && \Storage::disk('public')->exists($music->file)) {
            \Storage::disk('public')->delete($music->file);
        }

        $music->delete();

        return redirect()->back()->with('success', 'Lagu berhasil dihapus');
    }
}