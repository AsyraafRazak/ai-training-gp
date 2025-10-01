<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg h-[600px] flex flex-col">
    <!-- Header -->
    <div class="bg-primary text-white p-4 rounded-t-lg flex justify-between items-center">
        <div class="flex items-center">
            <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <h3 class="font-semibold">{{ $currentLanguage === 'en' ? 'FAQ Assistant' : 'Pembantu Soalan Lazim' }}</h3>
                <p class="text-sm opacity-90">{{ $currentLanguage === 'en' ? 'Ask me anything!' : 'Tanya saya apa sahaja!' }}</p>
            </div>
        </div>

        <!-- Language Switcher -->
        <div class="flex items-center space-x-2">
            <button
                wire:click="switchLanguage('en')"
                class="px-3 py-1 rounded {{ $currentLanguage === 'en' ? 'bg-white text-primary' : 'bg-blue-600 hover:bg-blue-500' }} text-sm font-medium transition-colors">
                EN
            </button>
            <button
                wire:click="switchLanguage('ms')"
                class="px-3 py-1 rounded {{ $currentLanguage === 'ms' ? 'bg-white text-primary' : 'bg-blue-600 hover:bg-blue-500' }} text-sm font-medium transition-colors">
                BM
            </button>
        </div>
    </div>

    <!-- Chat Messages -->
    <div class="flex-1 overflow-y-auto p-4 space-y-4" id="chatMessages">
        @foreach($messages as $index => $message)
            <div class="flex {{ $message['type'] === 'user' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-lg {{
                    $message['type'] === 'user'
                        ? 'chat-bubble-user'
                        : ($message['source'] === 'ai' ? 'chat-bubble-ai' : 'chat-bubble-bot')
                }}">
                    @if($message['type'] === 'bot' && isset($message['source']) && $message['source'] === 'ai')
                        <div class="flex items-center mb-2">
                            <svg class="w-4 h-4 text-yellow-600 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-xs font-medium text-yellow-800">{{ $currentLanguage === 'en' ? 'AI Generated' : 'Dijana AI' }}</span>
                        </div>
                    @endif

                    @if($message['type'] === 'bot' && isset($message['source']) && $message['source'] === 'database')
                        <div class="flex items-center mb-2">
                            <svg class="w-4 h-4 text-green-600 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-xs font-medium text-green-800">{{ $currentLanguage === 'en' ? 'Official Answer' : 'Jawapan Rasmi' }}</span>
                        </div>
                    @endif

                    <p class="text-sm">{{ $message['text'] }}</p>
                    <p class="text-xs opacity-70 mt-1">{{ $message['timestamp']->format('H:i') }}</p>
                </div>
            </div>
        @endforeach

        @if($isLoading)
            <div class="flex justify-start">
                <div class="chat-bubble-bot flex items-center">
                    <div class="spinner mr-2"></div>
                    <span class="text-sm">{{ $currentLanguage === 'en' ? 'Thinking...' : 'Berfikir...' }}</span>
                </div>
            </div>
        @endif
    </div>

    <!-- Input Area -->
    <div class="border-t p-4">
        <form wire:submit.prevent="sendMessage" class="flex items-center space-x-2">
            <div class="flex-1">
                <input
                    type="text"
                    wire:model="userInput"
                    wire:keydown.enter="sendMessage"
                    placeholder="{{ $currentLanguage === 'en' ? 'Type your question here...' : 'Taip soalan anda di sini...' }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                    {{ $isLoading ? 'disabled' : '' }}
                >
            </div>

            <button
                type="submit"
                {{ $isLoading ? 'disabled' : '' }}
                class="bg-primary hover:bg-blue-700 disabled:bg-gray-400 text-white px-6 py-2 rounded-lg font-medium transition-colors flex items-center">
                @if($isLoading)
                    <div class="spinner mr-2"></div>
                @else
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                    </svg>
                @endif
            </button>

            <button
                type="button"
                wire:click="clearChat"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                {{ $currentLanguage === 'en' ? 'Clear' : 'Kosong' }}
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('livewire:updated', () => {
        const chatMessages = document.getElementById('chatMessages');
        chatMessages.scrollTop = chatMessages.scrollHeight;
    });
</script>
