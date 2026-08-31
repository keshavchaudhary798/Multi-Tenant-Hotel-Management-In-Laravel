<div 
    x-data="aiChatWidget()" 
    class="fixed bottom-6 right-6 z-50 flex flex-col items-end font-sans"
>
    <!-- Chat Window -->
    <div 
        x-show="isOpen" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="mb-4 w-80 sm:w-96 bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden flex flex-col"
        style="height: 500px; max-height: calc(100vh - 120px);"
        style="display: none;"
    >
        <!-- Header -->
        <div class="bg-indigo-600 dark:bg-indigo-700 text-white px-4 py-3 flex justify-between items-center shadow-md z-10">
            <div class="flex items-center space-x-2">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <h3 class="font-semibold text-lg">AI Assistant</h3>
            </div>
            <button @click="isOpen = false" class="text-white hover:text-indigo-200 transition-colors focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div class="flex-1 p-4 overflow-y-auto bg-gray-50 dark:bg-gray-900 space-y-4" id="chat-messages-container">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.role === 'user' ? 'bg-indigo-600 text-white rounded-l-2xl rounded-tr-2xl' : 'bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded-r-2xl rounded-tl-2xl border border-gray-100 dark:border-gray-600 shadow-sm'"
                         class="max-w-[85%] px-4 py-2.5 text-sm text-left">
                        <div x-html="formatMessage(msg.content)" class="leading-relaxed space-y-2"></div>
                    </div>
                </div>
            </template>
            
            <!-- Loading Indicator -->
            <div x-show="isLoading" class="flex justify-start">
                <div class="bg-white dark:bg-gray-700 rounded-r-2xl rounded-tl-2xl px-4 py-3 shadow-sm border border-gray-100 dark:border-gray-600 flex space-x-1.5 items-center">
                    <div class="w-2 h-2 bg-gray-400 dark:bg-gray-300 rounded-full animate-bounce" style="animation-delay: 0s"></div>
                    <div class="w-2 h-2 bg-gray-400 dark:bg-gray-300 rounded-full animate-bounce" style="animation-delay: 0.15s"></div>
                    <div class="w-2 h-2 bg-gray-400 dark:bg-gray-300 rounded-full animate-bounce" style="animation-delay: 0.3s"></div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-3 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
            <form @submit.prevent="sendMessage" class="flex space-x-2">
                <input 
                    x-model="newMessage" 
                    type="text" 
                    class="flex-1 border border-gray-300 dark:border-gray-600 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white transition-shadow" 
                    placeholder="Ask me anything..."
                    :disabled="isLoading"
                >
                <button 
                    type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-full p-2.5 flex items-center justify-center transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="isLoading || newMessage.trim() === ''"
                >
                    <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Toggle Button -->
    <button 
        @click="isOpen = !isOpen; if(isOpen) setTimeout(() => scrollToBottom(), 100)" 
        class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        :class="isOpen ? 'bg-gray-800 hover:bg-gray-900' : ''"
    >
        <svg x-show="!isOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
        <svg x-show="isOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('aiChatWidget', () => ({
        isOpen: false,
        newMessage: '',
        isLoading: false,
        messages: [
            { role: 'assistant', content: 'Hi there! I am your AI assistant. How can I help you manage your hotel today?' }
        ],

        formatMessage(text) {
            if (!text) return '';
            // Escape HTML first
            let html = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            // Convert code blocks
            html = html.replace(/```(.*?)```/gs, '<pre class="bg-gray-800 text-gray-200 p-2 rounded mt-1 mb-1 text-xs overflow-x-auto"><code>$1</code></pre>');
            // Convert inline code
            html = html.replace(/`([^`]+)`/g, '<code class="bg-gray-200 dark:bg-gray-600 px-1 rounded text-xs">$1</code>');
            // Convert bold
            html = html.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
            // Convert italics
            html = html.replace(/\*([^*]+)\*/g, '<em>$1</em>');
            // Convert newlines
            html = html.replace(/\n/g, '<br>');
            return html;
        },
        
        scrollToBottom() {
            const container = document.getElementById('chat-messages-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        },

        async sendMessage() {
            if (this.newMessage.trim() === '') return;
            
            const userText = this.newMessage;
            this.newMessage = '';
            
            // Add user message
            this.messages.push({ role: 'user', content: userText });
            this.isLoading = true;
            setTimeout(() => this.scrollToBottom(), 50);

            try {
                // Get CSRF token
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const response = await fetch('/ai-chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({
                        message: userText,
                        history: this.messages.slice(0, -1) // send all but the current
                    })
                });

                const data = await response.json();
                
                if (response.ok) {
                    this.messages.push({ role: 'assistant', content: data.reply });
                } else {
                    this.messages.push({ role: 'assistant', content: data.reply || 'Sorry, something went wrong.' });
                }
            } catch (error) {
                this.messages.push({ role: 'assistant', content: 'Error connecting to the server.' });
            } finally {
                this.isLoading = false;
                setTimeout(() => this.scrollToBottom(), 50);
            }
        }
    }));
});
</script>
