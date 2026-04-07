<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Chat;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Tampilkan halaman chat
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Admin: list semua user non-admin
            $users = User::where('role', '!=', 'admin')->get();

            // User yang sedang dipilih (dari URL ?user=ID)
            $selectedUser = $request->user ? User::find($request->user) : null;

            $messages = collect();

            if ($selectedUser) {
                // Ambil pesan antara admin dan user terpilih
                $messages = Chat::where(function($q) use ($selectedUser) {
                        $q->where('sender_id', $selectedUser->id)
                          ->where('receiver_id', Auth::id());
                    })
                    ->orWhere(function($q) use ($selectedUser) {
                        $q->where('sender_id', Auth::id())
                          ->where('receiver_id', $selectedUser->id);
                    })
                    ->orderBy('created_at', 'asc')
                    ->get();

                // Tandai pesan dari user ini sudah dibaca
                Chat::where('sender_id', $selectedUser->id)
                    ->where('receiver_id', Auth::id())
                    ->where('is_read', false)
                    ->update(['is_read' => true]);
            }

            return view('chat.admin', compact('users', 'messages', 'selectedUser'));

        } else {
            // User: chat hanya dengan admin
            $admin = User::where('role', 'admin')->first();

            $messages = Chat::where(function($q) use ($user, $admin) {
                    $q->where('sender_id', $user->id)
                      ->where('receiver_id', $admin->id);
                })
                ->orWhere(function($q) use ($user, $admin) {
                    $q->where('sender_id', $admin->id)
                      ->where('receiver_id', $user->id);
                })
                ->orderBy('created_at', 'asc')
                ->get();

            // Tandai pesan dari admin sudah dibaca
            Chat::where('sender_id', $admin->id)
                ->where('receiver_id', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            return view('chat.user', compact('messages', 'admin'));
        }
    }

    /**
     * Kirim pesan
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'receiver_id' => 'nullable|exists:users,id'
        ]);

        $user = Auth::user();
        $receiverId = $request->receiver_id;

        // Jika user biasa, kirim ke admin kalau receiver_id kosong
        if (!$receiverId && $user->role !== 'admin') {
            $receiverId = User::where('role', 'admin')->first()->id;
        }

        Chat::create([
            'sender_id' => $user->id,
            'receiver_id' => $receiverId,
            'message' => $request->message,
            'is_read' => false
        ]);

        return redirect()->back();
    }



    
    /**
     * Ambil pesan terbaru antara user login dan user tertentu (AJAX polling)
     */
    public function fetchMessages(User $user)
    {
        $auth = Auth::user();

        $messages = Chat::where(function($q) use ($user, $auth) {
                $q->where('sender_id', $user->id)
                  ->where('receiver_id', $auth->id);
            })
            ->orWhere(function($q) use ($user, $auth) {
                $q->where('sender_id', $auth->id)
                  ->where('receiver_id', $user->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    /**
     * Ambil jumlah pesan belum dibaca per user (notif badge)
     */
    public function fetchNotifications()
    {
        $authId = Auth::id();

        $counts = Chat::where('receiver_id', $authId)
                      ->where('is_read', false)
                      ->selectRaw('sender_id, COUNT(*) as count')
                      ->groupBy('sender_id')
                      ->pluck('count','sender_id');

        return response()->json($counts);
    }
}