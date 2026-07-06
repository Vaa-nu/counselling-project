document.getElementById('send-btn').addEventListener('click', sendMessage);

function sendMessage() {
    const chatInput = document.getElementById('chat-input');
    const message = chatInput.value.trim();

    if (message !== '') {
        const chatBox = document.getElementById('chat-box');
        const msgDiv = document.createElement('div');
        msgDiv.classList.add('message');
        msgDiv.textContent = `${client}: ${message}`;
        chatBox.appendChild(msgDiv);

        chatInput.value = '';

        // Scroll to the bottom of the chat box
        chatBox.scrollTop = chatBox.scrollHeight;

        // Send the message to the server
        sendToServer(client, message);
    }
}

function sendToServer(client, message) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'chat.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        if (xhr.status === 200) {
            console.log('Message sent to server');
            fetchMessages();
        }
    };
    xhr.send(`client=${encodeURIComponent(client)}&message=${encodeURIComponent(message)}`);
}

function fetchMessages() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'fetch_messages.php', true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            const chatBox = document.getElementById('chat-box');
            chatBox.innerHTML = xhr.responseText;
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    };
    xhr.send();
}

// Fetch messages every 2 seconds to update chat
setInterval(fetchMessages, 2000);

