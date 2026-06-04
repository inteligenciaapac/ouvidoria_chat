document.addEventListener("DOMContentLoaded", function() {
    // Alternador de Modo Escuro
    const btnDark = document.getElementById("toggle-dark");
    if(btnDark) {
        btnDark.addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");
        });
    }

    // Alternador de Alto Contraste
    const btnContrast = document.getElementById("toggle-contrast");
    if(btnContrast) {
        btnContrast.addEventListener("click", () => {
            document.body.classList.toggle("high-contrast");
        });
    }

    // Controle de Anonimato no Formulário de Manifestações
    const checkAnonimo = document.getElementById("anonimo");
    const camposIdentificacao = document.getElementById("campos-identificacao");

    if(checkAnonimo && camposIdentificacao) {
        checkAnonimo.addEventListener("change", function() {
            if(this.checked) {
                camposIdentificacao.style.display = "none";
                document.querySelectorAll(".req-id").forEach(el => el.removeAttribute("required"));
            } else {
                camposIdentificacao.style.display = "block";
                document.querySelectorAll(".req-id").forEach(el => el.setAttribute("required", "required"));
            }
        });
    }
});

// Mock Chat Online simulado
function abrirChat() {
    alert("Iniciando atendimento via Chat Online UniOuv...\nConectando com o próximo atendente disponível.");
}

const form = document.getElementById('chat-form');

const chatBox = document.getElementById('chat-box');

if(form){

    form.addEventListener('submit', function(e){

        e.preventDefault();

        const input = document.getElementById('mensagem');

        const texto = input.value.trim();

        if(texto === '') return;

        // mensagem do usuário
        const userMsg = document.createElement('div');

        userMsg.classList.add('message', 'user');

        userMsg.innerHTML = texto;

        chatBox.appendChild(userMsg);

        fetch('chatbot.php', {

    method: 'POST',

    headers: {
        'Content-Type':
        'application/x-www-form-urlencoded'
    },

    body:
    'mensagem=' + encodeURIComponent(texto)

})

.then(res => res.text())

.then(resposta => {

    const botMsg =
    document.createElement('div');

    botMsg.classList.add('message', 'bot');

    botMsg.innerHTML = resposta;

    chatBox.appendChild(botMsg);

    chatBox.scrollTop =
    chatBox.scrollHeight;

})

.catch(() => {

    const botMsg =
    document.createElement('div');

    botMsg.classList.add('message', 'bot');

    botMsg.innerHTML =
    "Erro ao conectar com a IA.";

    chatBox.appendChild(botMsg);

});

        // limpa campo
        input.value = '';

        // rolagem automática
        chatBox.scrollTop =
        chatBox.scrollHeight;

    });

}

// Controle de tamanho da fonte
  
    let fontSize = localStorage.getItem('fontSize') || 100;
    document.body.style.fontSize = fontSize + '%';

    const btnIncrease = document.getElementById('font-increase');
    const btnDecrease = document.getElementById('font-decrease');

    if(btnIncrease){
        btnIncrease.addEventListener('click', () => {
            if(fontSize < 160){
                fontSize = parseInt(fontSize) + 10;
                document.body.style.fontSize = fontSize + '%';
                localStorage.setItem('fontSize', fontSize);
            }
        });
    }

    if(btnDecrease){
        btnDecrease.addEventListener('click', () => {
            if(fontSize > 80){
                fontSize = parseInt(fontSize) - 10;
                document.body.style.fontSize = fontSize + '%';
                localStorage.setItem('fontSize', fontSize);
            }
        });
    }

