<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Music;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = DB::table('schedules')->get();

        foreach ($schedules as $s) {
            $s->assignments = DB::table('schedule_assignments')
                ->join('users', 'users.id', '=', 'schedule_assignments.user_id')
                ->where('schedule_id', $s->id)
                ->select('users.name', 'schedule_assignments.role')
                ->get();
        }

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'koordinator_musik') {
            abort(403);
        }

        $users = User::whereIn('role', ['pelayan_musik', 'koordinator_musik'])->get();
        return view('schedules.create', compact('users'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'koordinator_musik') {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date',
            'drum' => 'nullable|exists:users,id',
            'bass' => 'nullable|exists:users,id',
            'piano' => 'nullable|exists:users,id',
            'gitar' => 'nullable|exists:users,id',
            'filler' => 'nullable|exists:users,id',
        ]);

        // 1️⃣ Simpan jadwal
        $scheduleId = DB::table('schedules')->insertGetId([
            'date' => $request->date,
            'created_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // 2️⃣ Simpan assignments dan ambil data user untuk WA
        $roles = [
            'drum' => 'Drum',
            'bass' => 'Bass',
            'piano' => 'Piano',
            'gitar' => 'Gitar',
            'filler' => 'Filler',
        ];

        $assignedUsers = [];

        foreach ($roles as $input => $roleName) {
            if ($request->$input) {
                DB::table('schedule_assignments')->insert([
                    'schedule_id' => $scheduleId,
                    'user_id' => $request->$input,
                    'role' => strtolower($roleName),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $assignedUsers[$roleName] = User::find($request->$input);
            }
        }

        // 3️⃣ Buat pesan gabungan
        $message = "Shalom!, berikut pelayan Musik ibadah GKP Jogja {$request->date}:\n";
        foreach ($roles as $roleName) {
            if (isset($assignedUsers[$roleName])) {
                $message .= "{$roleName}: {$assignedUsers[$roleName]->name}\n";
            }
        }

        // 4️⃣ Kirim WA ke semua petugas yang ditugasi
        foreach ($assignedUsers as $user) {
            if ($user && $user->phone) {
                $this->sendWhatsapp($user->phone, $message);
            }
        }

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dibuat dan WA dikirim ke petugas.');
    }

    // 🔹 Fungsi kirim WA pakai cURL
    private function sendWhatsapp($phone, $message)
    {
        $token = "1x4WmoBdnv8RyqcCH43f";

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.fonnte.com/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'target' => $phone, // format internasional tanpa "+"
                'message' => $message,
            ],
            CURLOPT_HTTPHEADER => [
                "Authorization: $token"
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $response; // bisa di-debug dd($response)
    }

    // 🔹 Method selectSongs untuk WL
    public function selectSongs($scheduleId)
    {
        if (auth()->user()->role !== 'wl') {
            abort(403);
        }

        $musics = Music::all();

        return view('schedules.select_songs', compact('musics', 'scheduleId'));
    }

    // 🔹 Method updateSongs versi baru
    public function updateSongs(Request $request, $scheduleId)
    {
        if (auth()->user()->role !== 'wl') {
            abort(403);
        }

        $userId = auth()->id();

        $existingSongs = DB::table('schedule_songs')
            ->where('schedule_id', $scheduleId)
            ->where('user_id', $userId)
            ->pluck('music_id')
            ->toArray();

        $newSongs = $request->input('songs', []);

        $toInsert = array_diff($newSongs, $existingSongs);
        $toDelete = array_diff($existingSongs, $newSongs);

        if (!empty($toDelete)) {
            DB::table('schedule_songs')
                ->where('schedule_id', $scheduleId)
                ->where('user_id', $userId)
                ->whereIn('music_id', $toDelete)
                ->delete();
        }

        if (!empty($toInsert)) {
            $insertData = [];
            foreach ($toInsert as $musicId) {
                $insertData[] = [
                    'schedule_id' => $scheduleId,
                    'music_id' => $musicId,
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            DB::table('schedule_songs')->insert($insertData);
        }

        return redirect()->route('schedules.index')->with('success', 'Lagu berhasil diperbarui');
    }
}