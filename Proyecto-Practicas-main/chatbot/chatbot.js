document.getElementById("chatbot-icon").addEventListener("click", () => {
  document.getElementById("chatbot-window").classList.toggle("hidden");
});

document.getElementById("chatbot-send").addEventListener("click", sendMessage);
document.getElementById("chatbot-input").addEventListener("keypress", e => {
  if (e.key === "Enter") sendMessage();
});

function sendMessage() {
  const input = document.getElementById("chatbot-input");
  const text = input.value.trim();
  if (!text) return;

  addMessage("user", text);
  input.value = "";

  fetch("server/openai.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ message: text })
  })
  .then(res => res.json())
  .then(data => {
    addMessage("bot", data.reply);
  })
  .catch(err => {
    addMessage("bot", "⚠️ Error al conectar con el servidor.");
    console.error(err);
  });
}

function addMessage(sender, text) {
  const container = document.getElementById("chatbot-messages");
  const msg = document.createElement("div");
  msg.className = sender;
  msg.textContent = text;
  container.appendChild(msg);
  container.scrollTop = container.scrollHeight;
}
