// Abre o vídeo selecionado
function abrirVideo(videoPath, title, desc) {
  window.location.href = `video.html?v=${encodeURIComponent(videoPath)}&t=${encodeURIComponent(title)}&d=${encodeURIComponent(desc)}`;
}

// 🔎 Pesquisa
const searchInput = document.getElementById("searchInput");
if (searchInput) {
  searchInput.addEventListener("keyup", () => {
    const filter = searchInput.value.toLowerCase();
    const videos = document.querySelectorAll(".video-card");
    videos.forEach(card => {
      const title = card.querySelector("h3").textContent.toLowerCase();
      card.style.display = title.includes(filter) ? "" : "none";
    });
  });
}

// 💬 Chat IA simulado
function getBotReply(message) {
  message = message.toLowerCase();
  if (message.includes("oi")) return "Olá! Como posso te ajudar?";
  if (message.includes("equação")) return "Equações do 1º grau são expressões com incógnitas, como 2x + 3 = 7.";
  if (message.includes("revolução")) return "A Revolução Francesa começou em 1789 e foi um marco na história moderna.";
  return "Interessante! Pode me contar mais sobre o que você quer aprender?";
}

function sendMessage() {
  const input = document.getElementById("userInput");
  const chatBody = document.getElementById("chatBody");
  const userText = input.value.trim();
  if (!userText) return;

  chatBody.innerHTML += `<div class="user-msg">${userText}</div>`;
  input.value = "";

  setTimeout(() => {
    const botReply = getBotReply(userText);
    chatBody.innerHTML += `<div class="bot-msg">${botReply}</div>`;
    chatBody.scrollTop = chatBody.scrollHeight;
  }, 600);
}

// 🪟 Minimizar Chat
function toggleChat() {
  const chat = document.getElementById("chatContainer");
  chat.classList.toggle("minimized");
  const btn = document.getElementById("minimizeBtn");
  btn.textContent = chat.classList.contains("minimized") ? "⬆" : "–";
}