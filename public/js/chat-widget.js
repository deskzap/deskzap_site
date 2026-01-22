document.addEventListener('DOMContentLoaded', function() {
    createChatWidget();
});

function createChatWidget() {
    // Current Time for status
    const now = new Date();
    const timeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');

    const chatHtml = `
        <div id="deskzap-chat" class="chat-container d-none">
            <!-- Header WhatsApp Style -->
            <div class="chat-header">
                <div class="chat-avatar-container">
                    <img src="/public/images/atendente-chat.png" alt="Atendente" class="chat-avatar">
                    <div class="chat-status-dot"></div>
                </div>
                <div class="chat-info">
                    <h5>Julia (Deskzap)</h5>
                    <span>Online agora</span>
                </div>
                <button onclick="toggleChat()" class="btn-close-chat"><i class="fa-solid fa-times"></i></button>
            </div>
            
            <!-- Body -->
            <div class="chat-body" id="chat-body">
                <div class="message bot-message">
                    Olá! Me chamo Julia. 👋<br>
                    Sou especialista em automação da Deskzap.<br>
                    Como posso te ajudar hoje?
                    <span class="msg-time">${timeStr}</span>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="chat-footer">
                <input type="text" id="chat-input" placeholder="Digite uma mensagem" onkeypress="handleEnter(event)">
                <button onclick="sendMessage()"><i class="fa-solid fa-paper-plane"></i></button>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', chatHtml);
}

function toggleChat() {
    const chat = document.getElementById('deskzap-chat');
    chat.classList.toggle('d-none');
    if (!chat.classList.contains('d-none')) {
        document.getElementById('chat-input').focus();
    }
}

function handleEnter(e) {
    if (e.key === 'Enter') sendMessage();
}

async function sendMessage() {
    const input = document.getElementById('chat-input');
    const message = input.value.trim();
    const chatBody = document.getElementById('chat-body');

    if (!message) return;

    // User Message
    appendMessage(message, 'user-message');
    input.value = '';
    input.disabled = true;

    // Loading
    const loadingId = appendMessage('Digitando...', 'bot-message loading');

    try {
        const response = await fetch('/chat-proxy', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                message: message,
                sessionId: getSessionId() 
            })
        });

        const data = await response.json();
        
        // Remove loading
        document.getElementById(loadingId).remove();
        
        if (data.reply) {
            appendMessage(data.reply, 'bot-message');
        } else {
            appendMessage('Desculpe, não entendi. Pode repetir?', 'bot-message');
        }

    } catch (error) {
        document.getElementById(loadingId).remove();
        appendMessage('Erro de conexão. Tente novamente.', 'bot-message');
    } finally {
        input.disabled = false;
        input.focus();
    }
}

function appendMessage(text, className) {
    const chatBody = document.getElementById('chat-body');
    const div = document.createElement('div');
    const id = 'msg-' + Date.now();
    div.id = id;
    div.className = `message ${className}`;
    div.innerText = text;
    chatBody.appendChild(div);
    chatBody.scrollTop = chatBody.scrollHeight;
    return id;
}

function getSessionId() {
    let id = localStorage.getItem('chat_session_id');
    if (!id) {
        id = 'sess_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('chat_session_id', id);
    }
    return id;
}
