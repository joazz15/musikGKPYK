<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Carbon\Carbon;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['required', 'string', 'max:20'], // wajib untuk OTP
        ]);

        // format nomor HP internasional
        $phone = $request->phone;
        if (substr($phone, 0, 1) == "0") {
            $phone = "+62" . substr($phone, 1);
        }

        // generate OTP 6 digit sebagai string
        $otp = strval(rand(100000, 999999));

        // simpan user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $phone,
            'role' => 'pelayan_musik', // default
            'otp' => $otp,
            'otp_expired_at' => Carbon::now()->addMinutes(5),
            'is_verified' => false
        ]);

        // kirim OTP via WhatsApp Fonnte
        $this->sendOtpWhatsapp($phone, $otp);

        // jangan login dulu, tunggu verifikasi OTP
        return redirect()->route('otp.verify', $user->id)
                         ->with('success', 'OTP telah dikirim ke WhatsApp Anda');
    }

    /**
     * Kirim OTP ke WhatsApp via Fonnte
     */
    private function sendOtpWhatsapp($phone, $otp)
    {
        $token = "1x4WmoBdnv8RyqcCH43f";
        $message = "Kode OTP kamu: $otp";

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.fonnte.com/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'target' => $phone,
                'message' => $message,
            ],
            CURLOPT_HTTPHEADER => [
                "Authorization: $token"
            ],
        ]);
        $response = curl_exec($curl);
        curl_close($curl);

        return $response;
    }

    /**
     * Show OTP verification form
     */
    public function showOtpForm(User $user): View
    {
        return view('auth.otp-verify', compact('user'));
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request, User $user) // Hapus : View untuk fleksibel
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        // loose comparison untuk string vs int
        if ($user->otp == $request->otp && now()->lt($user->otp_expired_at)) {
            $user->update([
                'is_verified' => true,
                'otp' => null,
                'otp_expired_at' => null
            ]);

            // trigger event setelah verifikasi
            event(new Registered($user));
            Auth::login($user);

            return redirect()->route('dashboard')->with('success', 'Akun berhasil diverifikasi!');
        }

        // Jika OTP salah atau expired, tampilkan halaman custom dengan button login
        return response()->view('auth.otp-expired');
    }
}