<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">

            <h3 class="text-lg font-semibold mb-6 text-gray-700">
                Selamat datang, {{ auth()->user()->name }} 👋
            </h3>

            {{-- GRID MENU --}}
            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                {{-- MUSIK --}}
                <a href="{{ route('musics.index') }}"
                   class="flex flex-col items-start p-5 bg-white rounded-xl shadow hover:shadow-lg transition w-full">
                    <div class="text-3xl mb-2">🎵</div>
                    <div class="font-bold text-lg">Daftar Lagu</div>
                    <div class="text-sm text-gray-500">Lihat & upload lagu</div>
                </a>

                {{-- UPLOAD --}}
                <a href="{{ route('musics.create') }}"
                   class="flex flex-col items-start p-5 bg-white rounded-xl shadow hover:shadow-lg transition w-full">
                    <div class="text-3xl mb-2">⬆️</div>
                    <div class="font-bold text-lg">Upload Lagu</div>
                    <div class="text-sm text-gray-500">Tambah lagu baru</div>
                </a>

                {{-- USER (ADMIN ONLY) --}}
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('users.index') }}"
                   class="flex flex-col items-start p-5 bg-white rounded-xl shadow hover:shadow-lg transition w-full">
                    <div class="text-3xl mb-2">👥</div>
                    <div class="font-bold text-lg">Manajemen User</div>
                    <div class="text-sm text-gray-500">Kelola user & role</div>
                </a>
                @endif

                {{-- JADWAL --}}
                <a href="{{ route('schedules.index') }}"
                   class="flex flex-col items-start p-5 bg-white rounded-xl shadow hover:shadow-lg transition w-full">
                    <div class="text-3xl mb-2">📅</div>
                    <div class="font-bold text-lg">Jadwal Pelayanan</div>
                    <div class="text-sm text-gray-500">Lihat jadwal musik</div>
                </a>

                {{-- CHAT --}}
                <a href="{{ route('chat.index') }}"
                   class="flex flex-col items-start p-5 bg-white rounded-xl shadow hover:shadow-lg transition w-full">
                    <div class="text-3xl mb-2">💬</div>
                    <div class="font-bold text-lg">Hubungi Admin</div>
                    <div class="text-sm text-gray-500">Butuh bantuan admin</div>
                </a>
            </div>

            {{-- MAP ADMIN --}}
            @if(auth()->user()->role === 'admin' && count($allUsers) > 0)
            <div class="mt-8">
                <h3 class="text-lg font-semibold mb-4 text-gray-700">
                    Lokasi Login Terakhir Semua User
                </h3>
                <div id="map" style="height: 300px;"></div>
            </div>
            @endif

        </div>
    </div>

    {{-- Leaflet CSS & JS hanya untuk admin --}}
    @if(auth()->user()->role === 'admin' && count($allUsers) > 0)
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const users = @json($allUsers);
        const map = L.map('map').setView([-7.782, 110.367], 12); // default Jogja

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        users.forEach(u => {
            let markerIcon = L.icon({
                iconUrl: u.role === 'admin'
                    ? 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png'
                    : 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                shadowSize: [41, 41]
            });

            const popup = L.popup().setContent(`
                <strong>${u.name} (${u.role})</strong><br>
                Login terakhir: <span class="login-time" data-time="${u.last_login_at}">${u.last_login_at}</span>
            `);

            L.marker([u.last_latitude, u.last_longitude], {icon: markerIcon})
                .addTo(map)
                .bindPopup(popup);
        });

        function updateLoginTimes() {
            document.querySelectorAll('.login-time').forEach(el => {
                const time = new Date(el.dataset.time);
                const options = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
                el.textContent = time.toLocaleString('id-ID', options);
            });
        }

        updateLoginTimes();
        setInterval(updateLoginTimes, 1000);
    </script>
    @endif

    {{-- Ambil lokasi user saat login --}}
    <script>
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                fetch('/save-location', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude
                    })
                });
            });
        }
    </script>
</x-app-layout>