<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Chat sama User
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto flex gap-6">

        {{-- List user --}}
        <div id="userList" class="w-1/4 border p-4 rounded space-y-2 bg-white shadow-sm">
            @foreach($users as $u)
                <a href="{{ route('chat.index', ['user' => $u->id]) }}"
                   class="user-link relative block p-2 rounded transition 
                   hover:bg-blue-800 hover:text-white
                   {{ optional($selectedUser)->id == $u->id ? 'bg-blue-900 text-white' : 'text-gray-800' }}"
                   data-user-id="{{ $u->id }}">
                   
                   <div class="font-medium">{{ $u->name }}</div>
                   <div class="text-xs opacity-70">Klik untuk chat</div>

                   {{-- Badge notif --}}
                   <span class="notif-badge absolute top-1 right-2 bg-red-600 text-white text-xs px-2 py-0.5 rounded-full hidden">0</span>
                </a>
            @endforeach
        </div>

        {{-- Chat room --}}
        <div class="w-3/4 flex flex-col border rounded bg-white shadow-sm">
            
            {{-- Header chat --}}
            @if($selectedUser)
                <div class="p-3 border-b font-semibold">
                    {{ $selectedUser->name }}
                </div>
            @endif
            

            <div id="chatBox" class="flex-1 overflow-y-auto h-[400px] p-4 space-y-2">
                @foreach($messages as $msg)
                    <div class="p-2 rounded max-w-[70%]
                        {{ $msg->sender_id === auth()->id() 
                            ? 'bg-indigo-100 ml-auto text-right' 
                            : 'bg-gray-100' }}">
                        <p>{{ $msg->message }}</p>
                        <span class="text-xs text-gray-500">
                            {{ $msg->created_at->format('H:i') }}
                        </span>
                    </div>
                @endforeach
            </div>

            @if($selectedUser)
            <form id="chatForm" action="{{ route('chat.send') }}" method="POST" class="flex gap-2 p-3 border-t">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $selectedUser->id }}">
                <input type="text" name="message" 
                    id="messageInput"
                    class="flex-1 border rounded px-3 py-2 focus:ring-2 focus:ring-indigo-400" 
                    placeholder="Ketik pesan..." required>
                <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded transition">
                    Kirim
                </button>
            </form>
            @endif
        </div>
    </div>

    {{-- Script AJAX Realtime --}}
    <script>
        const chatBox = document.getElementById('chatBox');
        const selectedUserId = {{ $selectedUser ? $selectedUser->id : 'null' }};
        const userLinks = document.querySelectorAll('.user-link');

        // Scroll ke bawah
        function scrollToBottom() {
            if(chatBox){
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        }

        // Fetch chat messages untuk user terpilih
        function fetchMessages() {
            if(!selectedUserId) return;

            fetch(`/chat/fetch/${selectedUserId}`)
                .then(res => res.json())
                .then(data => {
                    chatBox.innerHTML = '';
                    data.forEach(msg => {
                        const div = document.createElement('div');
                        div.classList.add('p-2','rounded','max-w-[70%]');
                        if(msg.sender_id === {{ auth()->id() }}){
                            div.classList.add('bg-indigo-100','ml-auto','text-right');
                        } else {
                            div.classList.add('bg-gray-100');
                        }
                        div.innerHTML = `<p>${msg.message}</p>
                                         <span class="text-xs text-gray-500">${new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}</span>`;
                        chatBox.appendChild(div);
                    });
                    scrollToBottom();
                })
                .catch(err => console.error(err));
        }

        // Fetch jumlah pesan baru per user
        function fetchNotifications() {
            fetch(`/chat/fetch-notif`) // route baru
                .then(res => res.json())
                .then(data => {
                    userLinks.forEach(link => {
                        const userId = link.dataset.userId;
                        const badge = link.querySelector('.notif-badge');
                        const count = data[userId] || 0;
                        if(count > 0){
                            badge.textContent = count;
                            badge.classList.remove('hidden');
                        } else {
                            badge.classList.add('hidden');
                        }
                    });
                })
                .catch(err => console.error(err));
        }

        // Polling messages dan notif
        setInterval(() => {
            fetchMessages();
            fetchNotifications();
        }, 2000);

        // Submit form via AJAX
        const chatForm = document.getElementById('chatForm');
        if(chatForm){
            chatForm.addEventListener('submit', function(e){
                e.preventDefault();
                const formData = new FormData(chatForm);
                fetch(chatForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': formData.get('_token')
                    },
                    body: formData
                }).then(res => {
                    document.getElementById('messageInput').value = '';
                    fetchMessages(); // refresh chat
                    fetchNotifications(); // update badge
                }).catch(err => console.error(err));
            });
        }

        scrollToBottom();
        fetchNotifications();
    </script>
</x-app-layout>