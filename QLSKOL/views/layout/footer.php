    </main>
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> WYEND. Đồ án Quản lý Sự kiện.</p>
        </div>
    </footer>
    
    <!-- Chatbot Widget -->
    <div id="chatbot-widget" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; font-family: 'Inter', sans-serif;">
        <!-- Chat Window -->
        <div id="chatbot-window" style="display: none; width: 350px; max-width: 90vw; height: 450px; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); flex-direction: column; overflow: hidden; margin-bottom: 15px; border: 1px solid #e5e7eb;">
            <!-- Header -->
            <div style="background: var(--primary-color, #4F46E5); color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 10px; height: 10px; background: #10B981; border-radius: 50%;"></div>
                    <strong style="font-size: 1.1rem;">WYEND Assistant</strong>
                </div>
                <button onclick="toggleChatbot()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; line-height: 1;">&times;</button>
            </div>
            
            <!-- Messages Area -->
            <div id="chatbot-messages" style="flex-grow: 1; padding: 15px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; background: #f9fafb;">
                <div class="bot-message" style="align-self: flex-start; background: #E5E7EB; color: #111; padding: 10px 15px; border-radius: 15px 15px 15px 0; max-width: 80%; font-size: 0.95rem; line-height: 1.4;">
                    Xin chào 👋! Tôi là trợ lý ảo của WYEND. Hãy hỏi tôi về bất cứ điều gì bạn cần hỗ trợ nhé!
                </div>
            </div>
            
            <!-- Input Area -->
            <form id="chatbot-form" style="display: flex; padding: 10px; background: white; border-top: 1px solid #e5e7eb; gap: 8px;">
                <input type="text" id="chatbot-input" placeholder="Nhập tin nhắn..." style="flex-grow: 1; padding: 10px 15px; border: 1px solid #d1d5db; border-radius: 20px; outline: none; font-size: 0.95rem;" required autocomplete="off">
                <button type="submit" style="background: var(--primary-color, #4F46E5); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0;">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/></svg>
                </button>
            </form>
        </div>
        
        <!-- Toggle Button -->
        <button id="chatbot-toggle" onclick="toggleChatbot()" style="background: var(--primary-color, #4F46E5); color: white; border: none; width: 60px; height: 60px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; cursor: pointer; float: right; transition: transform 0.2s;">
            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
        </button>
    </div>

    <script>
        const chatWindow = document.getElementById('chatbot-window');
        const chatMessages = document.getElementById('chatbot-messages');
        const chatForm = document.getElementById('chatbot-form');
        const chatInput = document.getElementById('chatbot-input');

        function toggleChatbot() {
            if (chatWindow.style.display === 'none' || chatWindow.style.display === '') {
                chatWindow.style.display = 'flex';
                document.getElementById('chatbot-toggle').style.transform = 'scale(0.8)';
            } else {
                chatWindow.style.display = 'none';
                document.getElementById('chatbot-toggle').style.transform = 'scale(1)';
            }
        }

        function appendMessage(text, sender, buttons = null) {
            const wrapperDiv = document.createElement('div');
            wrapperDiv.style.alignSelf = sender === 'user' ? 'flex-end' : 'flex-start';
            wrapperDiv.style.maxWidth = '85%';
            wrapperDiv.style.display = 'flex';
            wrapperDiv.style.flexDirection = 'column';
            wrapperDiv.style.gap = '8px';

            const msgDiv = document.createElement('div');
            msgDiv.style.background = sender === 'user' ? 'var(--primary-color, #4F46E5)' : '#E5E7EB';
            msgDiv.style.color = sender === 'user' ? 'white' : '#111';
            msgDiv.style.padding = '10px 15px';
            msgDiv.style.borderRadius = sender === 'user' ? '15px 15px 0 15px' : '15px 15px 15px 0';
            msgDiv.style.fontSize = '0.95rem';
            msgDiv.style.lineHeight = '1.4';
            msgDiv.innerHTML = text;
            
            wrapperDiv.appendChild(msgDiv);

            if (buttons && buttons.length > 0) {
                const buttonsDiv = document.createElement('div');
                buttonsDiv.style.display = 'flex';
                buttonsDiv.style.flexWrap = 'wrap';
                buttonsDiv.style.gap = '6px';
                
                buttons.forEach(btnText => {
                    const btn = document.createElement('button');
                    btn.innerText = btnText;
                    btn.style.background = '#fff';
                    btn.style.border = '1px solid var(--primary-color, #4F46E5)';
                    btn.style.color = 'var(--primary-color, #4F46E5)';
                    btn.style.padding = '6px 12px';
                    btn.style.borderRadius = '20px';
                    btn.style.fontSize = '0.85rem';
                    btn.style.cursor = 'pointer';
                    btn.style.transition = 'all 0.2s';
                    
                    btn.onmouseover = () => {
                        btn.style.background = 'var(--primary-color, #4F46E5)';
                        btn.style.color = '#fff';
                    };
                    btn.onmouseout = () => {
                        btn.style.background = '#fff';
                        btn.style.color = 'var(--primary-color, #4F46E5)';
                    };
                    
                    btn.onclick = () => {
                        chatInput.value = btnText;
                        chatForm.dispatchEvent(new Event('submit'));
                    };
                    
                    buttonsDiv.appendChild(btn);
                });
                wrapperDiv.appendChild(buttonsDiv);
            }

            chatMessages.appendChild(wrapperDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = chatInput.value.trim();
            if (!message) return;

            // Add user message
            appendMessage(message, 'user');
            chatInput.value = '';

            // Add typing indicator
            const typingId = 'typing-' + Date.now();
            const typingDiv = document.createElement('div');
            typingDiv.id = typingId;
            typingDiv.style.alignSelf = 'flex-start';
            typingDiv.style.color = '#6B7280';
            typingDiv.style.fontSize = '0.85rem';
            typingDiv.innerText = 'Đang gõ...';
            chatMessages.appendChild(typingDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            try {
                const formData = new FormData();
                formData.append('message', message);
                
                const response = await fetch('index.php?controller=chatbot&action=reply', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                // Remove typing indicator
                const typingEl = document.getElementById(typingId);
                if(typingEl) typingEl.remove();
                
                // Add bot message
                appendMessage(data.reply || 'Xin lỗi, đã có lỗi xảy ra.', 'bot', data.buttons || null);
                
                if (data.redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 800);
                }
            } catch (err) {
                const typingEl = document.getElementById(typingId);
                if(typingEl) typingEl.remove();
                appendMessage('Mất kết nối máy chủ.', 'bot');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
