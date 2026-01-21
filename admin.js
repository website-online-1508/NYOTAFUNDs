const messagesBox = document.getElementById("messagesBox");
const messageInput = document.getElementById("messageInput");
const sendBtn = document.getElementById("sendBtn");
const typingStatus = document.getElementById("typingStatus");

const adminId = "admin";

// Send message
sendBtn.addEventListener("click", sendMessage);
messageInput.addEventListener("keydown", () => updateTypingStatus(true));
messageInput.addEventListener("keyup", () => updateTypingStatus(false));

function sendMessage() {
    const text = messageInput.value.trim();
    if(text === "") return;
    
    db.collection("chat").add({
        sender: adminId,
        message: text,
        timestamp: new Date(),
        read: false
    });
    messageInput.value = "";
}

// Typing indicator
function updateTypingStatus(isTyping){
    db.collection("typing_status").doc(adminId).set({ typing: isTyping });
}

// Listen for messages
db.collection("chat").orderBy("timestamp").onSnapshot(snapshot => {
    messagesBox.innerHTML = "";
    snapshot.forEach(doc => {
        const msg = doc.data();
        const div = document.createElement("div");
        div.className = msg.sender === adminId ? "msg admin-msg" : "msg user-msg";
        div.innerHTML = `<span>${msg.message}</span> ${msg.read && msg.sender !== adminId ? '✔️' : ''}`;
        messagesBox.appendChild(div);

        // Mark user messages as read
        if(msg.sender !== adminId && !msg.read){
            db.collection("chat").doc(doc.id).update({read:true});
        }
    });
    messagesBox.scrollTop = messagesBox.scrollHeight;
});