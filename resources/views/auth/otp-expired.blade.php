<x-guest-layout>
    <div class="text-center mt-10">
        <h1 class="text-2xl font-bold mb-4 text-green-600">
            Selamat! OTP berhasil diverifikasi. Anda kembali ke halaman Login
        </h1>
        <p class="mb-6 text-gray-700">
            Anda kembali secara otomatis dalam <span id="countdown">3</span> detik
        </p> 

        <!-- Button untuk langsung ke login dengan teks hitam -->
        <a id="loginButton" href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-black px-6 py-2 rounded">
            Ke Halaman Login
        </a>
    </div>

    <script>
        let countdown = 3; // detik awal
        const countdownEl = document.getElementById('countdown');
        const loginButton = document.getElementById('loginButton');

        const interval = setInterval(() => {
            countdown--; // kurangi 1
            countdownEl.textContent = countdown;

            if(countdown <= 0){
                clearInterval(interval);
                window.location.href = loginButton.href; // redirect ke login
            }
        }, 1000); // setiap 1 detik
    </script>
</x-guest-layout>