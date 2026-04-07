<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Perbarui info profil dan nomor telepon akun kamu.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Nama --}}
        <div>
            <x-input-label for="name" :value="__('Nama')" />
            @if(auth()->user()->role === 'admin')
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            @else
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full bg-gray-100 cursor-not-allowed" :value="old('name', $user->name)" disabled />
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Jika terdapat kesalahan nama dapat segera menghubungi admin.') }}
                </p>
            @endif
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Phone --}}
        <div>
            <x-input-label for="phone" :value="__('Nomor Telepon')" />
    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" required autocomplete="tel" />
    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>