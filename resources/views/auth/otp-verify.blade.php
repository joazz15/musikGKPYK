<x-guest-layout>
    <div class="text-center mt-10">
        <h1 class="text-2xl font-bold mb-4 text-green-600">Selamat! OTP berhasil diverifikasi. Anda kembali ke halaman Login</h1>
        <p class="mb-6 text-gray-700">Anda bisa melakukan login sekarang.</p>
        <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
            Ke Halaman Login
        </a>
    </div>
</x-guest-layout>