<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Chat sama Admin
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-3xl mx-auto flex flex-col gap-4">

        {{-- Chat box --}}
        <div id="chatBox" class="flex-1 space-y-4 overflow-y-auto h-[400px] p-4 border rounded bg-white shadow-sm">
            @foreach($messages as $msg)
                <div class="p-3 rounded-lg max-w-[70%] {{ $msg->sender_id === auth()->id() ? 'bg-indigo-100 ml-auto text-right' : 'bg-gray-100' }}">
                    <p>{{ $msg->message }}</p>
                    <span class="text-xs text-gray-500">{{ $msg->created_at->format('H:i, d M') }}</span>
                </div>
            @endforeach
        </div>

        {{-- Form kirim pesan --}}
        <form id="chatForm" action="{{ route('chat.send') }}" method="POST" class="mt-4 flex gap-2">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $admin->id }}">
            <input type="text" name="message" id="messageInput" class="flex-1 border rounded px-3 py-2 focus:ring-2 focus:ring-indigo-400" placeholder="Ketik pesan..." required>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded transition">Kirim</button>
        </form>
    </div>

    {{-- Script AJAX Realtime --}}
    <script>
        const chatBox = document.getElementById('chatBox');
        const adminId = {{ $admin->id }};

        // Scroll ke bawah
        function scrollToBottom() {
            if(chatBox){
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        }

        // Fetch messages via AJAX
        function fetchMessages() {
            fetch(`/chat/fetch/${adminId}`)
                .then(res => res.json())
                .then(data => {
                    chatBox.innerHTML = '';
                    data.forEach(msg => {
                        const div = document.createElement('div');
                        div.classList.add('p-3','rounded-lg','max-w-[70%]');
                        if(msg.sender_id === {{ auth()->id() }}){
                            div.classList.add('bg-indigo-100','ml-auto','text-right');
                        } else {
                            div.classList.add('bg-gray-100');
                        }
                        div.innerHTML = `<p>${msg.message}</p>
                                         <span class="text-xs text-gray-500">${new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}, ${new Date(msg.created_at).toLocaleDateString([], {day:'2-digit', month:'short'})}</span>`;
                        chatBox.appendChild(div);
                    });
                    scrollToBottom();
                })
                .catch(err => console.error(err));
        }

        // Polling tiap 2 detik
        setInterval(fetchMessages, 2000);

        // Kirim pesan via AJAX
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
                }).catch(err => console.error(err));
            });
        }

        // Scroll awal
        scrollToBottom();
    </script>
</x-app-layout>