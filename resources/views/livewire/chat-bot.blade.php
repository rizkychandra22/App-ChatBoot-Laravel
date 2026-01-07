<div class="flex flex-col h-screen bg-base-200">
    <div class="navbar bg-primary text-primary-content shadow-lg">
        <a class="btn btn-ghost text-xl">Livechat Gemini AI</a>
    </div>

    <div class="flex-1 overflow-y-auto p-4 space-y-4" id="chat-window">
        @foreach($chats as $chat)
            <div class="chat {{ $chat['role'] == 'bot' ? 'chat-start' : 'chat-end' }}">
                <div class="chat-header opacity-50 mb-1">
                    {{ $chat['role'] == 'bot' ? 'Asisten Gemini AI' : 'Anda' }}
                </div>
                <div class="chat-bubble {{ $chat['role'] == 'bot' ? 'chat-bubble-primary' : 'chat-bubble-info' }}">
                    {{ $chat['content'] }}
                </div>
            </div>
        @endforeach

        <div wire:loading wire:target="sendMessage" class="chat chat-start">
            <div class="chat-bubble chat-bubble-ghost">
                Sedang berfikir...
                <span class="loading loading-dots loading-md"></span>
            </div>
        </div>
    </div>

    <div class="p-4 bg-base-100 border-t">
        <form wire:submit.prevent="sendMessage" class="flex gap-2">
            <input 
                wire:model="message" 
                type="text" 
                placeholder="Tulis pertanyaan Anda..." 
                class="input input-bordered w-full"
                required
            />
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                Kirim
            </button>
        </form>
    </div>
</div>