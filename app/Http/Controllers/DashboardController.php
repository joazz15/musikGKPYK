<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $allUsers = [];

        // Hanya admin yang melihat semua lokasi user
        if ($user->role === 'admin') {
            $allUsers = DB::table('users')
                ->select('name', 'role', 'last_latitude', 'last_longitude', 'last_login_at')
                ->whereNotNull('last_latitude')
                ->whereNotNull('last_longitude')
                ->get();
        }

        return view('dashboard', [
            'user' => $user,
            'allUsers' => $allUsers
        ]);
    }
}