document.getElementById("send-btn").addEventListener("click", sendMessage);

document.getElementById("user-input")
.addEventListener("keypress", function(e) {

    if(e.key === "Enter") {
        sendMessage();
    }

});

async function sendMessage() {

    const inputField =
        document.getElementById("user-input");

    const message =
        inputField.value.trim();

    if(message === "") return;

    addMessage(message, "user-message");

    inputField.value = "";

    try {

        const formData = new FormData();

        formData.append("message", message);

        const response =
            await fetch("chat.php", {
                method: "POST",
                body: formData
            });

        const botReply =
            await response.text();

        addMessage(botReply, "bot-message");

    }
    catch(error) {

        addMessage(
            "Server Error",
            "bot-message"
        );

        console.error(error);

    }

}

function addMessage(text, className) {

    const chatBox =
        document.getElementById("chat-box");

    const div =
        document.createElement("div");

    div.classList.add(className);

    div.textContent = text;

    chatBox.appendChild(div);

    chatBox.scrollTop =
        chatBox.scrollHeight;

}