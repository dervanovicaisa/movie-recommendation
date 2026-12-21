
document.addEventListener('DOMContentLoaded', function () {
    const chatForm = document.getElementById('chatForm');

    if (!chatForm) return;

    const input = document.getElementById('message');
    const chat = document.getElementById('chatMessages');
    const button = chatForm.querySelector('button');


    const newChatBtn = document.getElementById('newChatBtn');
    const clearChatBtn = document.getElementById('clearChatBtn');

    const welcomeMessage = `
        <div class="assistant-message mb-3">
            <div>
                Hi! I'm your TRACKMOVIE assistant.
                Tell me what kind of movie or TV show you're looking for!
            </div>
        </div>
    `;

    newChatBtn.addEventListener('click', function () {
        chat.innerHTML = welcomeMessage;
        input.value = '';
        input.focus();
    });

    clearChatBtn.addEventListener('click', function () {
        chat.innerHTML = '';
        input.value = '';
        input.focus();
    });


    chatForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const message = input.value.trim();

        if (!message) return;

        // User message
        const userMessage = document.createElement('div');
        userMessage.className = 'user-message';

        const userBubble = document.createElement('div');
        userBubble.textContent = message;

        userMessage.appendChild(userBubble);
        chat.appendChild(userMessage);

        input.value = '';
        button.disabled = true;

        // Assistant loading message
        const loading = document.createElement('div');
        loading.className = 'assistant-message';

        const assistantBubble = document.createElement('div');
        assistantBubble.textContent = 'Thinking...';

        loading.appendChild(assistantBubble);
        chat.appendChild(loading);

        chat.scrollTop = chat.scrollHeight;

        try {
            const response = await fetch(chatForm.dataset.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': chatForm.querySelector('[name="_token"]').value
                },
                body: JSON.stringify({
                    message: message
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Something went wrong.');
            }

            assistantBubble.textContent = data.reply;

        } catch (error) {
            assistantBubble.textContent = error.message ||
                'Unable to connect to the assistant.';
        } finally {
            button.disabled = false;
            input.focus();
            chat.scrollTop = chat.scrollHeight;
        }
    });
});
