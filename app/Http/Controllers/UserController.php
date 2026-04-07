<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class UserController extends Controller
{
    // Tampilkan semua user
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Form tambah user
    public function create()
    {
        return view('users.create');
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'otp' => null,
            'otp_expired_at' => null,
            'is_verified' => false,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    // Form edit user
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Update data user
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6',
            'role' => 'required|string',
        ]);

        $updateData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
    }

    // Hapus user
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }

    // Generate OTP untuk user
    public function generateOtp(User $user)
    {
        $otp = rand(100000, 999999); // 6 digit OTP
        $user->update([
            'otp' => $otp,
            'otp_expired_at' => Carbon::now()->addMinutes(5), // OTP valid 5 menit
        ]);

        // Bisa kirim via SMS/WhatsApp di sini
        // contoh: sendOtp($user->phone, $otp);

        return back()->with('success', "OTP berhasil dikirim: $otp");
    }

    // Verifikasi OTP
    public function verifyOtp(Request $request, User $user)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        if ($user->otp !== $request->otp) {
            return back()->with('error', 'OTP salah!');
        }

        if (Carbon::now()->gt($user->otp_expired_at)) {
            return back()->with('error', 'OTP sudah kadaluarsa!');
        }

        $user->update([
            'is_verified' => true,
            'otp' => null,
            'otp_expired_at' => null,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diverifikasi!');
    }
}