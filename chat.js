const userPhone = localStorage.getItem("userPhone");
if(!userPhone) window.location.href="../register.html";

const messagesBox = document.getElementById("messagesBox");
const messageInput = document.getElementById("messageInput");
const sendBtn = document.getElementById("sendBtn");
const typingStatus = document.getElementById("typingStatus");

// Send message
sendBtn.addEventListener("click", sendMessage);
messageInput.addEventListener("keydown", () => updateTypingStatus(true));
messageInput.addEventListener("keyup", () => updateTypingStatus(false));

function sendMessage() {
    const text = messageInput.value.trim();
    if(text === "") return;
    
    db.collection("chat").add({
        sender: userPhone,
        message: text,
        timestamp: new Date(),
        read: false
    });
    messageInput.value = "";
}

// Typing indicator
function updateTypingStatus(isTyping) {
    db.collection("typing_status").doc(userPhone).set({ typing: isTyping });
}

// Listen for messages
db.collection("chat").orderBy("timestamp").onSnapshot(snapshot => {
    messagesBox.innerHTML = "";
    snapshot.forEach(doc => {
        const msg = doc.data();
        const div = document.createElement("div");
        div.className = msg.sender === userPhone ? "msg user-msg" : "msg admin-msg";
        div.innerHTML = `<span>${msg.message}</span> ${msg.read && msg.sender !== userPhone ? '✔️' : ''}`;
        messagesBox.appendChild(div);

        // Mark admin messages as read
        if(msg.sender !== userPhone && !msg.read){
            db.collection("chat").doc(doc.id).update({read:true});
        }
    });
    messagesBox.scrollTop = messagesBox.scrollHeight;
});

// Listen for admin typing
db.collection("typing_status").doc("admin").onSnapshot(doc => {
    if(doc.exists && doc.data().typing) {
        typingStatus.innerText = "Admin is typing...";
    } else {
        typingStatus.innerText = "";
    }
});