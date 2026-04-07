<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit User
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl mx-auto bg-white shadow-md rounded-lg p-6">

            <!-- Form -->
            <form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-gray-700 font-medium mb-1">Nama</label>
                    <input type="text" name="name" id="name" value="{{ $user->name }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-gray-700 font-medium mb-1">No. Telepon</label>
                    <input type="text" name="phone" id="phone" value="{{ $user->phone }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ $user->email }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Role -->
                <div>
                    <label for="role" class="block text-gray-700 font-medium mb-1">Role</label>
                    <select name="role" id="role"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="koordinator_musik" {{ $user->role == 'koordinator_musik' ? 'selected' : '' }}>Koordinator Musik</option>
                        <option value="pelayan_musik" {{ $user->role == 'pelayan_musik' ? 'selected' : '' }}>Pelayan Musik</option>
                        <option value="wl" {{ $user->role == 'wl' ? 'selected' : '' }}>WL</option>
                        <option value="koordinator_lain" {{ $user->role == 'koordinator_lain' ? 'selected' : '' }}>Koordinator Lain</option>
                    </select>
                </div>

                <!-- Submit -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>