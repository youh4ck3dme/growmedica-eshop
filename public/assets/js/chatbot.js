document.addEventListener('DOMContentLoaded', () => {
    const launcher = document.querySelector('.chatbot-launcher');
    const container = document.querySelector('.chat-container');
    const closeBtn = document.querySelector('.close-chat');
    const sendBtn = document.getElementById('send-chat');
    const input = document.getElementById('chat-input');
    const messages = document.querySelector('.chat-messages');

    launcher.addEventListener('click', () => {
        container.style.display = 'flex';
        launcher.style.display = 'none';
        input.focus();
    });

    closeBtn.addEventListener('click', () => {
        container.style.display = 'none';
        launcher.style.display = 'flex';
    });

    async function sendMessage(textOverride = null) {
        const text = textOverride || input.value.trim();
        if (!text && !textOverride) return;

        if (!textOverride) {
            addMessage(text, 'user');
            input.value = '';
        }

        const typingId = addTypingIndicator();

        try {
            const response = await fetch('index.php?action=chat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });

            const data = await response.json();
            removeTypingIndicator(typingId);

            if (data.status === 'consent_required') {
                renderConsent(data);
            } else {
                addMessage(data.response || 'Prepáčte, nastala chyba.', 'bot');
            }
        } catch (e) {
            console.error('Chat error:', e);
            removeTypingIndicator(typingId);
            addMessage('Momentálne mám technické ťažkosti, skúste to neskôr.', 'bot');
        }
    }

    function renderConsent(data) {
        const div = document.createElement('div');
        div.className = 'message bot consent-gate';
        div.style.background = '#fef3c7';
        div.style.border = '1px solid #f59e0b';
        div.style.color = '#92400e';
        
        let html = `<p style="margin-bottom: 0.75rem; font-weight: 600;">⚠️ ${data.message}</p>`;
        html += '<div style="display: flex; flex-direction: column; gap: 0.5rem;">';
        
        data.options.forEach(opt => {
            html += `<button class="btn btn-primary consent-btn" data-id="${opt.id}" style="font-size: 0.8rem; padding: 0.4rem;">${opt.label}</button>`;
        });
        
        html += '</div>';
        div.innerHTML = html;
        messages.appendChild(div);
        
        div.querySelectorAll('.consent-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.getAttribute('data-id');
                if (id === 'grant') {
                    await grantConsent();
                    div.remove();
                    addMessage('Ďakujeme za súhlas. Pokračujem v spracovaní vašej požiadavky...', 'bot');
                    sendMessage(input.lastMessage); // Retry with original message
                } else {
                    div.remove();
                    addMessage('Rozumiem. Budem odpovedať bez spracovania citlivých údajov.', 'bot');
                    // In a real scenario, we'd tell the orchestrator to ignore medical context
                }
            });
        });
        
        messages.scrollTop = messages.scrollHeight;
    }

    async function grantConsent() {
        try {
            await fetch('index.php?action=grant_consent', { method: 'POST' });
        } catch (e) {
            console.error('Consent error:', e);
        }
    }

    function addMessage(text, side) {
        const div = document.createElement('div');
        div.className = `message ${side}`;
        div.style.opacity = '0';
        div.style.transform = 'translateY(10px)';
        div.style.transition = 'all 0.3s ease';
        div.innerHTML = text.replace(/\n/g, '<br>');
        messages.appendChild(div);
        
        if (side === 'user') input.lastMessage = text;

        setTimeout(() => {
            div.style.opacity = '1';
            div.style.transform = 'translateY(0)';
        }, 10);

        messages.scrollTop = messages.scrollHeight;
    }

    function addTypingIndicator() {
        const id = 'typing-' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.className = 'message bot';
        div.innerHTML = '<span class="typing-dot">.</span><span class="typing-dot">.</span><span class="typing-dot">.</span>';
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return id;
    }

    function removeTypingIndicator(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });
});

// CSS pre bodky (vložené dynamicky ak nie je v style.css)
const style = document.createElement('style');
style.textContent = `
    .typing-dot {
        animation: typing 1.4s infinite;
        font-size: 1.5rem;
        line-height: 0;
        display: inline-block;
        margin: 0 1px;
    }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); opacity: 0.3; }
        30% { transform: translateY(-5px); opacity: 1; }
    }
`;
document.head.appendChild(style);
