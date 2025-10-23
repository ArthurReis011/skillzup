<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pagamento - SkillzUp</title>
    <link rel="stylesheet" href="stylePagamento.css"> 

    <script>
        let tempoRestante = 1080;

        function iniciarTimer() {
            const contador = document.getElementById("timer");
            const intervalo = setInterval(() => {
                tempoRestante--;
                const minutos = Math.floor(tempoRestante / 60);
                const segundos = tempoRestante % 60;
                contador.textContent = `${minutos}:${segundos.toString().padStart(2, "0")}`;
                if (tempoRestante <= 0) {
                    clearInterval(intervalo);
                    alert("O tempo para a transação expirou!");
                }
            }, 1000);
        }

        // Função de redirecionamento para a página de aulas (index_5.php)
        function irParaAulas() {
            window.location.href = "index_5.php";
        }

        // Seleciona o plano e mostra as opções de pagamento se necessário
        function selecionarPlano(plano) {
            const planos = document.querySelectorAll('.plano-card');
            planos.forEach(p => p.classList.remove('ativo'));
            document.getElementById(plano).classList.add('ativo');

            const metodos = document.querySelector('.pagamento-opcoes');
            const avisoGratuito = document.getElementById('aviso-gratuito');
            const btnAulas = document.getElementById('btn-ir-aulas');
            
            document.querySelectorAll('.metodo').forEach(div => div.style.display = 'none');

            if (plano === 'gratuito') {
                metodos.style.display = 'none';
                avisoGratuito.style.display = 'block';
                btnAulas.style.display = 'inline-block';
            } else {
                metodos.style.display = 'block';
                avisoGratuito.style.display = 'none';
                btnAulas.style.display = 'none';
            }
        }

        function mostrarMetodo(metodo) {
            document.querySelectorAll('.metodo').forEach(div => div.style.display = 'none');
            document.getElementById(metodo).style.display = 'block';
            
            if (metodo === 'credito') validarCampos('credito');
            if (metodo === 'debito') validarCampos('debito');
        }

        function formatarCartao(input) {
            let valor = input.value.replace(/\D/g, '').substring(0, 16);
            valor = valor.replace(/(\d{4})(?=\d)/g, '$1 ');
            input.value = valor.trim();
        }

        function formatarValidade(input) {
            let valor = input.value.replace(/\D/g, '');
            if (valor.length >= 3) {
                valor = valor.substring(0, 2) + '/' + valor.substring(2, 4);
            }
            input.value = valor;
        }

        function validarCampos(tipo) {
            const inputs = document.querySelectorAll(`#${tipo} input`);
            const erro = document.querySelector(`#${tipo} .erro`);
            const botao = document.querySelector(`#${tipo} .btn-finalizar`);
            let valido = true;
            inputs.forEach(input => {
                if (input.name === 'numCartao' && input.value.replace(/\s/g, '').length !== 16) valido = false;
                else if (input.name === 'validade' && input.value.length !== 5) valido = false;
                else if (input.name === 'cvv' && input.value.length !== 3) valido = false;
                else if (input.value.trim() === "") valido = false;
            });

            erro.style.display = valido ? "none" : "block";
            botao.style.display = valido ? "inline-block" : "none";
        }

        // ✅ ALTERAÇÃO FEITA AQUI:
        function finalizarPagamento() {
            alert("Pagamento finalizado com sucesso! Redirecionando para as aulas...");
            window.location.href = "index_5.php";
        }

        window.onload = () => {
            iniciarTimer();
            selecionarPlano('gratuito'); 
            document.querySelector('#credito input[maxlength="19"]').name = 'numCartao';
            document.querySelector('#credito input[maxlength="20"]').name = 'nomeImpresso';
            document.querySelector('#credito input[maxlength="5"]').name = 'validade';
            document.querySelector('#credito input[maxlength="3"]').name = 'cvv';

            document.querySelector('#debito input[maxlength="19"]').name = 'numCartao';
            document.querySelector('#debito input[maxlength="20"]').name = 'nomeImpresso';
            document.querySelector('#debito input[maxlength="5"]').name = 'validade';
            document.querySelector('#debito input[maxlength="3"]').name = 'cvv';
        };
    </script>
</head>
<body>

    <div class="navbar">
        <div class="logo">
            <img src="Logo.png" alt="Logo SkillzUp">
        </div>
        <div class="nav-links">
            <a href="index.php">Início</a>
            <a href="index_2.php">Sobre</a>
            <a href="index_3.php">Assinatura</a>
            <a href="index_5.php">Aulas</a>
        </div>
        <button class="login-btn" onclick="location.href='index_4.php'">Entrar/Cadastrar</button>
    </div>

    <section class="pagamento">
        <h1>Escolha seu plano</h1>
        <p>Tempo restante: <span id="timer">18:00</span> minutos</p>

        <div class="planos-container">
            <div id="gratuito" class="plano-card" onclick="selecionarPlano('gratuito')">
                <h3>Gratuito</h3>
                <p class="preco">R$0,00</p>
                <ul>
                    <li>Acesso limitado</li>
                    <li>Sem certificado</li>
                </ul>
            </div>

            <div id="mensal" class="plano-card" onclick="selecionarPlano('mensal')">
                <h3>Mensal</h3>
                <p class="preco">R$19,99</p>
                <ul>
                    <li>Acesso ilimitado</li>
                    <li>IA disponível 24h</li>
                    <li>Cancelamento fácil</li>
                </ul>
            </div>

            <div id="trimestral" class="plano-card" onclick="selecionarPlano('trimestral')">
                <h3>Trimestral</h3>
                <p class="preco">R$39,90</p>
                <ul>
                    <li>Tudo do mensal</li>
                    <li>Mais econômico</li>
                </ul>
            </div>

            <div id="anual" class="plano-card" onclick="selecionarPlano('anual')">
                <h3>Anual</h3>
                <p class="preco">R$119,90</p>
                <ul>
                    <li>Sai R$9,99/mês</li>
                    <li>Certificado exclusivo</li>
                </ul>
            </div>
        </div>

        <p id="aviso-gratuito" class="aviso-gratuito" style="display:none;">
            ✅ Você escolheu o plano gratuito. Nenhum pagamento é necessário.
            <button id="btn-ir-aulas" class="btn-ir-aulas" onclick="irParaAulas()" style="display:none; margin-top: 15px;">
                Ir para as Aulas
            </button>
        </p>

        <div class="pagamento-opcoes" style="display:none;">
            <h2>Escolha o método de pagamento</h2>

            <div class="opcoes">
                <button onclick="mostrarMetodo('pix')">Pix</button>
                <button onclick="mostrarMetodo('credito')">Cartão de Crédito</button>
                <button onclick="mostrarMetodo('debito')">Cartão de Débito</button>
            </div>

            <div id="pix" class="metodo" style="display:none;">
                <h2>Pagamento via Pix</h2>
                <img src="qrcode.png" alt="QR Code Pix" class="qrcode">
                <p style="color:black;">Escaneie o QR Code acima com o app do seu banco.</p>
            </div>

            <div id="credito" class="metodo" style="display:none;">
                <h2>Cartão de Crédito</h2>
                <div class="cartao">
                    <div class="linha">
                        <div class="input-container">
                            <input type="text" maxlength="19" placeholder=" "
                                oninput="formatarCartao(this); validarCampos('credito')">
                            <label>Número do Cartão</label>
                        </div>
                        <div class="input-container">
                            <input type="text" maxlength="20" placeholder=" " oninput="validarCampos('credito')">
                            <label>Nome Impresso</label>
                        </div>
                    </div>
                    <div class="linha">
                        <div class="input-container">
                            <input type="text" maxlength="5" placeholder=" " oninput="formatarValidade(this); validarCampos('credito')">
                            <label>MM/AA</label>
                        </div>
                        <div class="input-container">
                            <input type="text" maxlength="3" placeholder=" "
                                oninput="this.value=this.value.replace(/\\D/g,''); validarCampos('credito')">
                            <label>CVV</label>
                        </div>
                    </div>
                </div>
                <p class="erro" style="display:none;">Preencha todos os campos corretamente.</p>
                <button class="btn-finalizar" style="display:none;" onclick="finalizarPagamento()">Finalizar Pagamento</button>
            </div>

            <div id="debito" class="metodo" style="display:none;">
                <h2>Cartão de Débito</h2>
                <div class="cartao">
                    <div class="linha">
                        <div class="input-container">
                            <input type="text" maxlength="19" placeholder=" "
                                oninput="formatarCartao(this); validarCampos('debito')">
                            <label>Número do Cartão</label>
                        </div>
                        <div class="input-container">
                            <input type="text" maxlength="20" placeholder=" " oninput="validarCampos('debito')">
                            <label>Nome Impresso</label>
                        </div>
                    </div>
                    <div class="linha">
                        <div class="input-container">
                            <input type="text" maxlength="5" placeholder=" "
                                oninput="formatarValidade(this); validarCampos('debito')">
                            <label>MM/AA</label>
                        </div>
                        <div class="input-container">
                            <input type="text" maxlength="3" placeholder=" "
                                oninput="this.value=this.value.replace(/\\D/g,''); validarCampos('debito')">
                            <label>CVV</label>
                        </div>
                    </div>
                </div>
                <p class="erro" style="display:none;">Preencha todos os campos corretamente.</p>
                <button class="btn-finalizar" style="display:none;" onclick="finalizarPagamento()">Finalizar Pagamento</button>
            </div>
        </div>
    </section>

    <div class="footer">
        <a href="https://instagram.com" target="_blank">
            <img src="instagram 2.png" alt="Instagram">
        </a>
        <a href="https://youtube.com" target="_blank">
            <img src="youtube 2.png" alt="YouTube">
        </a>
        <a href="#">
            <img src="Group.png" alt="IA">
        </a>
    </div>

    <script>
        // Exibe o aviso gratuito e o botão "Ir para as Aulas" ao carregar
        document.getElementById('aviso-gratuito').style.display = 'block';
        document.getElementById('btn-ir-aulas').style.display = 'inline-block';
    </script>

</body>
</html>
