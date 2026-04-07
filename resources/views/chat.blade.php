<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Chat Admin
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto">
        <div class="flex flex-col md:flex-row gap-4">

            {{-- Sidebar User --}}
            <div class="w-full md:w-1/4 bg-white p-3 rounded shadow h-[500px] overflow-y-auto">
                <h3 class="font-bold mb-2">Users</h3>
                @foreach($users as $user)
                <button class="user-toggle w-full text-left p-2 rounded hover:bg-indigo-100 mb-1"
                        data-userid="{{ $user->id }}">
                    {{ $user->name }}
                </button>
                @endforeach
            </div>

            {{-- Chat Box --}}
            <div class="flex-1 bg-white p-3 rounded shadow flex flex-col h-[500px]">
                <div id="chatBox" class="flex-1 overflow-y-auto mb-2 p-2 border rounded flex flex-col gap-1"></div>
                <form id="chatForm" class="flex gap-2">
                    <input type="text" id="chatMessage" class="flex-1 border rounded p-2" placeholder="Tulis pesan..." required>
                    <button type="submit" class="bg-indigo-600 text-white px-4 rounded">Kirim</button>
                </form>
            </div>

        </div>
    </div>

    <script>
        let selectedUserId = null;
        const chatBox = document.getElementById('chatBox');
        const chatForm = document.getElementById('chatForm');
        const chatMessage = document.getElementById('chatMessage');
        const me = {{ auth()->id() }};

        // Toggle user
        document.querySelectorAll('.user-toggle').forEach(btn=>{
            btn.addEventListener('click',()=>{
                selectedUserId = btn.dataset.userid;
                document.querySelectorAll('.user-toggle').forEach(b => b.classList.remove('bg-indigo-200'));
                btn.classList.add('bg-indigo-200');
                fetchChats();
            });
        });

        // Ambil chat dari API
        async function fetchChats(){
            if(!selectedUserId) return;
            const res = await fetch(`{{ route('chats.index') }}?user_id=${selectedUserId}`);
            const chats = await res.json();
            chatBox.innerHTML = '';
            chats.forEach(c=>{
                const div = document.createElement('div');
                div.className = `mb-1 p-2 rounded max-w-[80%] ${c.sender_id==me?'bg-indigo-100 self-end':'bg-gray-200 self-start'}`;
                div.textContent = `${c.sender.name}: ${c.message}`;
                chatBox.appendChild(div);
            });
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Kirim pesan
        chatForm.addEventListener('submit', async (e)=>{
            e.preventDefault();
            if(!selectedUserId) return alert('Pilih user dulu!');
            const msg = chatMessage.value.trim();
            if(!msg) return;
            await fetch('{{ route("chats.send") }}',{
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}'
                },
                body: JSON.stringify({message: msg, receiver_id: selectedUserId})
            });
            chatMessage.value = '';
            fetchChats();
        });

        // Refresh chat setiap 2 detik
        setInterval(fetchChats, 2000);
    </script>
</x-app-layout>