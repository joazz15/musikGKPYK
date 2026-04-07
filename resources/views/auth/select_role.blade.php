<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-6 sm:p-8">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">
                Pilih Role untuk Login
            </h2>

            <form method="POST" action="{{ route('login.select-role.store') }}">
                @csrf
                <div class="space-y-4">
                    @foreach($users as $user)
                        <button type="submit" name="user_id" value="{{ $user->id }}"
                                class="w-full py-4 text-lg font-medium bg-indigo-600 text-white rounded-xl shadow hover:bg-indigo-700 transition duration-200">
                            {{ ucfirst(str_replace('_', ' ', $user->role)) }} – {{ $user->name }}
                        </button>
                    @endforeach
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>