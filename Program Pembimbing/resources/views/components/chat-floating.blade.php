<style>
    /* Floating Chat Widget Styles */
    #chat-widget {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        z-index: 1000;
        font-family: 'Inter', sans-serif;
    }

    #chat-window {
        background: white;
        width: 320px;
        height: 420px;
        border-radius: 16px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        margin-bottom: 1rem;
        border: 1px solid #e5e7eb;
        transform: scale(0);
        opacity: 0;
        transform-origin: bottom right;
        transition: transform 0.2s ease, opacity 0.2s ease;
    }

    #chat-window.active {
        transform: scale(1);
        opacity: 1;
    }

    .chat-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        padding: 1rem;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chat-header-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .chat-header h4 {
        font-weight: 600;
        font-size: 0.95rem;
        margin: 0;
    }

    .chat-header small {
        font-size: 0.7rem;
        opacity: 0.8;
    }

    .chat-header button {
        background: rgba(255,255,255,0.15);
        border: none;
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }

    .chat-header button:hover {
        background: rgba(255,255,255,0.25);
    }

    #chat-list {
        flex: 1;
        overflow-y: auto;
        background: #f9fafb;
    }

    .chat-contact {
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border-bottom: 1px solid #f3f4f6;
        cursor: pointer;
        transition: background 0.15s;
    }

    .chat-contact:hover {
        background: #f3f4f6;
    }

    .chat-contact.unread {
        background: #eff6ff;
    }

    .chat-contact-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: #6b7280;
        flex-shrink: 0;
    }

    .chat-contact-info {
        flex: 1;
        min-width: 0;
    }

    .chat-contact-info h5 {
        margin: 0;
        font-size: 0.85rem;
        font-weight: 600;
        color: #1f2937;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-contact-info p {
        margin: 0;
        font-size: 0.75rem;
        color: #6b7280;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-contact-time {
        font-size: 0.65rem;
        color: #9ca3af;
    }

    #chat-conversation {
        flex: 1;
        display: none;
        flex-direction: column;
        background: #f9fafb;
    }

    #chat-conversation.active {
        display: flex;
    }

    #messages-container {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .message-bubble {
        max-width: 80%;
        padding: 0.5rem 0.75rem;
        border-radius: 12px;
        font-size: 0.85rem;
        line-height: 1.4;
    }

    .message-bubble.sent {
        background: #3b82f6;
        color: white;
        align-self: flex-end;
        border-bottom-right-radius: 4px;
    }

    .message-bubble.received {
        background: #e5e7eb;
        color: #1f2937;
        align-self: flex-start;
        border-bottom-left-radius: 4px;
    }

    .message-time {
        font-size: 0.6rem;
        opacity: 0.7;
        text-align: right;
        margin-top: 0.25rem;
    }

    .chat-input-area {
        padding: 0.75rem;
        background: white;
        border-top: 1px solid #e5e7eb;
        display: flex;
        gap: 0.5rem;
    }

    .chat-input-area input {
        flex: 1;
        border: 1px solid #d1d5db;
        border-radius: 20px;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
        outline: none;
        transition: border-color 0.2s;
    }

    .chat-input-area input:focus {
        border-color: #3b82f6;
    }

    .chat-input-area button {
        background: #3b82f6;
        color: white;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }

    .chat-input-area button:hover {
        background: #2563eb;
    }

    #chat-toggle-btn {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: none;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
    }

    #chat-toggle-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5);
    }

    #chat-toggle-btn.hidden {
        display: none;
    }

    #unread-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #ef4444;
        color: white;
        font-size: 0.65rem;
        font-weight: 700;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #unread-badge.hidden {
        display: none;
    }

    .empty-state {
        padding: 2rem;
        text-align: center;
        color: #9ca3af;
        font-size: 0.85rem;
        line-height: 1.5;
    }
</style>

<div id="chat-widget">
    <!-- Chat Window -->
    <div id="chat-window">
        <!-- Header -->
        <div class="chat-header">
            <div class="chat-header-info">
                <button id="back-to-list" onclick="showChatList(event)" style="display: none;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <div>
                    <h4 id="chat-title">Pesan</h4>
                    <small id="chat-status">Online</small>
                </div>
            </div>
            <button onclick="toggleChat()">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Chat List -->
        <div id="chat-list">
            <div class="empty-state">Memuat...</div>
        </div>

        <!-- Conversation -->
        <div id="chat-conversation">
            <div id="messages-container"></div>
            <div class="chat-input-area">
                <input type="text" id="message-input" placeholder="Ketik pesan..." onkeypress="handleEnter(event)">
                <button onclick="sendMessage()">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Button -->
    <button id="chat-toggle-btn" onclick="toggleChat()">
        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
        <span id="unread-badge" class="hidden">0</span>
    </button>
</div>

<script>
    let currentReceiverId = null;
    let chatIsOpen = false;
    let pollingInterval = null;

    document.addEventListener('DOMContentLoaded', () => {
        fetchConversations();
        setInterval(fetchConversations, 10000);
    });

    function toggleChat() {
        const windowEl = document.getElementById('chat-window');
        const btnEl = document.getElementById('chat-toggle-btn');
        chatIsOpen = !chatIsOpen;

        if (chatIsOpen) {
            windowEl.classList.add('active');
            btnEl.classList.add('hidden');
            fetchConversations();
        } else {
            windowEl.classList.remove('active');
            btnEl.classList.remove('hidden');
            if(pollingInterval) clearInterval(pollingInterval);
        }
    }

    function showChatList(e) {
        if(e) e.stopPropagation();
        document.getElementById('chat-list').style.display = 'block';
        document.getElementById('chat-conversation').classList.remove('active');
        document.getElementById('back-to-list').style.display = 'none';
        document.getElementById('chat-title').innerText = 'Pesan';
        document.getElementById('chat-status').innerText = 'Online';
        currentReceiverId = null;
        if(pollingInterval) clearInterval(pollingInterval);
        fetchConversations();
    }

    function openChatWith(userId, userName) {
        if (!chatIsOpen) toggleChat();
        loadConversation(userId, userName);
    }

    async function fetchConversations() {
        try {
            const response = await fetch('/chat/conversations');
            const conversations = await response.json();
            renderChatList(conversations);
            
            let unreadCount = 0;
            conversations.forEach(c => unreadCount += c.unread_count);
            const badge = document.getElementById('unread-badge');
            if(unreadCount > 0) {
                badge.innerText = unreadCount;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        } catch (error) {
            console.error('Error fetching conversations:', error);
        }
    }

    function renderChatList(conversations) {
        const listEl = document.getElementById('chat-list');
        listEl.innerHTML = '';

        if (conversations.length === 0) {
            listEl.innerHTML = '<div class="empty-state">Belum ada percakapan.</div>';
            return;
        }

        conversations.forEach(c => {
            const contact = c.contact;
            const lastMsg = c.last_message;
            const isUnread = c.unread_count > 0;
            
            const div = document.createElement('div');
            div.className = `chat-contact ${isUnread ? 'unread' : ''}`;
            div.onclick = () => loadConversation(contact.id, contact.name);
            
            div.innerHTML = `
                <div class="chat-contact-avatar">${contact.name.charAt(0)}</div>
                <div class="chat-contact-info">
                    <h5>${contact.name}</h5>
                    <p>${lastMsg.sender_id === {{ auth()->id() }} ? 'Anda: ' : ''}${lastMsg.message}</p>
                </div>
                <span class="chat-contact-time">${new Date(lastMsg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
            `;
            listEl.appendChild(div);
        });
    }

    async function loadConversation(userId, userName) {
        currentReceiverId = userId;
        document.getElementById('chat-list').style.display = 'none';
        document.getElementById('chat-conversation').classList.add('active');
        document.getElementById('back-to-list').style.display = 'flex';
        document.getElementById('chat-title').innerText = userName;
        
        const container = document.getElementById('messages-container');
        container.innerHTML = '<div class="empty-state">Memuat pesan...</div>';

        await fetchMessages();
        
        if(pollingInterval) clearInterval(pollingInterval);
        pollingInterval = setInterval(fetchMessages, 3000);
    }

    async function fetchMessages() {
        if(!currentReceiverId) return;

        try {
            const response = await fetch(`/chat/messages/${currentReceiverId}`);
            const messages = await response.json();
            renderMessages(messages);
        } catch (error) {
            console.error('Error fetching messages:', error);
        }
    }

    function renderMessages(messages) {
        const container = document.getElementById('messages-container');
        container.innerHTML = '';
        const myId = {{ auth()->id() }};

        if (messages.length === 0) {
            container.innerHTML = '<div class="empty-state">Belum ada pesan. Mulai percakapan!</div>';
            return;
        }

        messages.forEach(msg => {
            const isMe = msg.sender_id === myId;
            const div = document.createElement('div');
            div.className = `message-bubble ${isMe ? 'sent' : 'received'}`;
            
            div.innerHTML = `
                <div>${msg.message}</div>
                <div class="message-time">${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
            `;
            container.appendChild(div);
        });
        
        container.scrollTop = container.scrollHeight;
    }

    async function sendMessage() {
        const input = document.getElementById('message-input');
        const message = input.value.trim();
        if (!message || !currentReceiverId) return;

        input.value = '';

        try {
            const response = await fetch('/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    receiver_id: currentReceiverId,
                    message: message
                })
            });

            if (response.ok) {
                fetchMessages();
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert('Gagal mengirim pesan');
        }
    }

    function handleEnter(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    }
</script>
