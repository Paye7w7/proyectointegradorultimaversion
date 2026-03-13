document.getElementById("chatbot-toggle").addEventListener("click", () => {
  const bot = document.getElementById("admin-chatbot");
  bot.style.display = bot.style.display === "none" ? "flex" : "none";
});

document.getElementById("admin-chat-input").addEventListener("keydown", function(e) {
  if (e.key === "Enter") {
    const input = this.value.trim();
    if (!input) return;

    appendMessage("Tú", input);
    this.value = "";

    fetch("../../controllers/chatbotAdminController.php", {
      method: "POST",
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ pregunta: input })
    })
    .then(res => res.json())
    .then(data => {
      appendMessage("Bot", data.respuesta);
    });
  }
});

function appendMessage(sender, message) {
  const log = document.getElementById("chat-log");
  const msg = document.createElement("div");
  msg.innerHTML = `<strong>${sender}:</strong> ${message}`;
  log.appendChild(msg);
  log.scrollTop = log.scrollHeight;
}
