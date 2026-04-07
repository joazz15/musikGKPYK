<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        $user->last_latitude = $request->latitude;
        $user->last_longitude = $request->longitude;
        $user->last_login_at = now();
        $user->save();

        return response()->json(['success' => true]);
    }
}