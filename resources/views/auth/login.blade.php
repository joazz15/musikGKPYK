<x-guest-layout>
    <!-- Judul di atas form login -->
    <div class="w-full max-w-md mx-auto text-center mb-6">
        <h1 class="text-3xl font-bold text-white">Pelayanan Musik GKP Jogja</h1>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- No. HP -->
        <div>
            <x-input-label for="login" :value="__('No. Hp')" />
            <x-text-input id="login" class="block mt-1 w-full" type="text" name="login" :value="old('login')" required autofocus />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4 relative">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full pr-28"  {{-- tambahkan padding kanan agar tombol tidak menutupi --}}
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            <!-- Tombol toggle password -->
            <button type="button" onclick="togglePassword()" 
                    class="absolute top-1/2 end-2 -translate-y-1/2 text-sm text-gray-200 hover:text-white font-medium">
                <span id="toggleText">Lihat Password</span>
            </button>
        </div>

        <!-- teks remember me -->

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Script toggle password -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleText = document.getElementById('toggleText');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleText.textContent = 'Sembunyikan';
            } else {
                passwordInput.type = 'password';
                toggleText.textContent = 'Lihat Password';
            }
        }
    </script>
</x-guest-layout>