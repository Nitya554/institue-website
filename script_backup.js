document.getElementById("send-btn").addEventListener("click", sendMessage);
document.getElementById("user-input").addEventListener("keypress", function(e) {
    if (e.key === "Enter") sendMessage();
});

function sendMessage() {
    const inputField = document.getElementById("user-input");
    const message = inputField.value.trim();
    if (message === "") return;

    addMessage(message, "user-message");
    inputField.value = "";

    // Simulate bot response
    setTimeout(() => {
        const botReply = getBotResponse(message);
        addMessage(botReply, "bot-message");
    }, 500);
}

function addMessage(text, className) {
    const chatBox = document.getElementById("chat-box");
    const messageDiv = document.createElement("div");
    messageDiv.classList.add(className);
    messageDiv.textContent = text;
    chatBox.appendChild(messageDiv);
    chatBox.scrollTop = chatBox.scrollHeight;
}

// Simple placeholder bot logic (replace with real API)
function getBotResponse(input) {
    const lower = input.toLowerCase();

    if (lower.includes("hii")) return "hii,how can i help you.";
    if (lower.includes("hi")) return "hii,how can i help you.";
    if (lower.includes("hiii")) return "hii,how can i help you.";
    if (lower.includes("hy")) return "hii,how can i help you.";
    if (lower.includes("hyy")) return "hii,how can i help you.";
    if (lower.includes("what is the college timing?")) return "our college timing is 8:30 to 4.";
    if (lower.includes("which course included?")) return "for more details about course,plese visit our course page.";
    if (lower.includes("give me the admission details")) return "Admissions are open! Please visit our admissions page.";
    if (lower.includes("how many fee?")) return "Our fee structure varies by course. Visit the fee details section.";
    if (lower.includes("When the admission process for Degree Engineering is likely to start?")) return "";
    if (lower.includes("Will there be any PIN distribution this time like previous?")) return "Entire admission process will be online. Hence, the registration will not require PIN as earlier. After registration, candidate needs to pay registration fees ONLINE through Credit Card/Net Banking/UPI interfaces.";
    if (lower.includes("Do I need to register differently for different courses?")) return "No. You do not require registering differently for different courses. The common application is available by single registration.";
    if (lower.includes("What are the fees to be paid for registration at the cyber space centers?")) return "The designated cyber space centers are for facilitation purpose at free of cost. There is no separate fee to be paid at help centre for registration";
    if (lower.includes("I am unable to register online, can I do it manually?")) return "No. You have to register online within time limit specified by ACPC.";
    if (lower.includes("Can I do online registration at home?")) return "Yes. From anywhere, Where the internet facility available.";
    if (lower.includes("Can I upload an individual marksheet, if I have more than one mark sheet? ")) return "No. it is compulsory to upload a single pdf for all marksheets.";
    if (lower.includes("Can I upload jpeg format of all documents? ")) return "No. You have to upload all documents in pdf format only, except photograph.";
    if (lower.includes("How can I edit registration details before and after confirming?")) return "Before confirmation of registration, you can edit registration details through online. After confirmation of registration, you have to reach put request through mail to ACPC.";
    if (lower.includes("If the income certificate is in the name of mother, will it be valid?")) return "If your father is alive, income certificate in the name of mother is not valid. In case of death of father, income certificate in name of mother is valid and student needs to submit photocopy of death certificate of father.";
    if (lower.includes("If I have appeared in JEE (Main) and GUJCET both, can i apply in both together?")) return "If you have passed your qualifying examination from schools located in Gujarat or your parents are Gujarat origin or belongs to category of services as mentioned in Rule, you can apply and eligible for both criteria of admission";
    return "Sorry, I don't have information on that yet.";

async function getBotResponse(input) {
    const response = await fetch("https://api.openai.com/v1/chat/completions", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Authorization": "Bearer YOUR_OPENAI_API_KEY"
        },
        body: JSON.stringify({
            model: "gpt-3.5-turbo",
            messages: [{ role: "user", content: input }]
        })
    });

<<<<<<< HEAD
    function startVoice() {

    if (!('webkitSpeechRecognition' in window)) {
        alert("Voice Search is not supported in this browser.");
        return;
    }

    const recognition = new webkitSpeechRecognition();

    recognition.lang = "en-IN";

    recognition.continuous = false;

    recognition.interimResults = false;

    recognition.start();

    recognition.onresult = function(event){

        let voiceText = event.results[0][0].transcript;

        document.getElementById("userInput").value = voiceText;

    };

    recognition.onerror = function(){

        alert("Voice recognition failed.");

    };

}

=======
>>>>>>> 1db0ec488451f9d639d184aa441fbaeb4c60d1d5
    const data = await response.json();
    return data.choices[0].message.content;   
}
}
