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
// =======================================
// Lógica de Status de Login na Navbar
// =======================================

function updateLoginButton() {
    // Pega o nome do usuário salvo no localStorage (simulação de sessão)
    const userName = localStorage.getItem('userName');
    const loginButton = document.querySelector('.login-btn');

    if (loginButton) {
        if (userName) {
            // Se o usuário estiver logado, muda o texto do botão para o nome
            loginButton.textContent = userName;
            loginButton.style.backgroundColor = 'var(--color-primary)'; // Deixa mais roxo
            loginButton.style.boxShadow = '0 4px 6px rgba(59, 10, 110, 0.4)';
            
            // Opcional: Altera a ação do botão ao clicar (para ir para o perfil/logout)
            loginButton.onclick = () => {
                alert(`Olá, ${userName}! Clique novamente para simular o acesso ao seu perfil.`);
                // Se você quiser que o clique deslogue, use: 
                // localStorage.removeItem('userName');
                // updateLoginButton();
            };
        } else {
            // Se não estiver logado, garante o texto original
            loginButton.textContent = 'Entrar/Cadastrar';
            // Garante o redirecionamento original para a página de login
            loginButton.onclick = () => {
                location.href='index_4.php';
            };
            // Você pode querer resetar os estilos se eles mudarem no login
            loginButton.style.backgroundColor = 'var(--color-secondary)';
            loginButton.style.boxShadow = '0 4px 6px rgba(30, 96, 214, 0.4)';
        }
    }
}

// 2. Chama a função para rodar quando a página carregar
window.addEventListener('load', updateLoginButton);

// 3. Opcional: Adiciona um listener para quando o localStorage mudar
// (Isto é útil se você quiser que o botão atualize quando o usuário logar em outra aba)
window.addEventListener('storage', updateLoginButton);  
// Abre o vídeo selecionado
function abrirVideo(videoPath, title, desc) {
    window.location.href = `video.php?v=${encodeURIComponent(videoPath)}&t=${encodeURIComponent(title)}&d=${encodeURIComponent(desc)}`;
}