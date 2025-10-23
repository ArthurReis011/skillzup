<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pagamento - SkillzUp</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        /* Estilos parecidos com sua página de login */
        .payment-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            color: white;
        }
        .payment-form-wrapper {
            background-color: #3E3355; /* Fundo do card */
            border-radius: 8px;
            padding: 30px 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .payment-form-wrapper h1 {
            color: #8A42DB; /* Roxo */
            text-align: center;
            margin-bottom: 30px;
        }
        .payment-form label {
            display: block;
            margin-bottom: 8px;
            color: #C4B4E0;
            font-size: 0.9em;
        }
        .payment-form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #5A4B78;
            border-radius: 6px;
            background-color: #2A2141; /* Fundo do input */
            color: white;
            font-size: 1em;
            box-sizing: border-box; /* Para o padding não quebrar a largura */
        }
        .form-row {
            display: flex;
            gap: 20px;
        }
        .form-row .form-group {
            flex: 1;
        }
        .btn-submit-payment {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background-color: #8A42DB;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-submit-payment:hover {
            background-color: #7035B5;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="payment-container">
        <div class="payment-form-wrapper">
            <h1 id="payment-title">Finalizar Assinatura</h1>
            
            <form id="paymentForm" class="payment-form" onsubmit="simularPagamento(event)">
                <div class="form-group">
                    <label for="cardName">Nome no Cartão</label>
                    <input type="text" id="cardName" placeholder="Como aparece no cartão" required>
                </div>
                
                <div class="form-group">
                    <label for="cardNumber">Número do Cartão</label>
                    <input type="text" id="cardNumber" placeholder="0000 0000 0000 0000" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="cardExpiry">Validade</label>
                        <input type="text" id="cardExpiry" placeholder="MM/AA" required>
                    </div>
                    <div class="form-group">
                        <label for="cardCVC">CVV</label>
                        <input type="text" id="cardCVC" placeholder="123" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit-payment">Finalizar Pagamento</button>
            </form>
        </div>
    </main>

    <script src="script.js"></script>
    <script>
        // Pega o plano da URL (ex: ?plano=mensal)
        const params = new URLSearchParams(window.location.search);
        const plano = params.get('plano');
        const titleEl = document.getElementById('payment-title');

        if (plano === 'trial') {
            titleEl.textContent = 'Iniciar Teste Gratuito';
        } else if (plano === 'mensal') {
            titleEl.textContent = 'Assinar Plano Mensal';
        } else if (plano === 'semestral') {
            titleEl.textContent = 'Assinar Plano Semestral';
        } else if (plano === 'anual') {
            titleEl.textContent = 'Assinar Plano Anual';
        }

        // Simula o pagamento
        function simularPagamento(event) {
            event.preventDefault(); // Impede o envio do formulário
            alert('🎉 Pagamento concluído com sucesso! Bem-vindo(a) ao SkillzUp Pro!');
            
            // Pega o nome do usuário (Arthur) do localStorage
            const userName = localStorage.getItem('userName') || 'Aluno(a)';
            
            // Redireciona para a página de aulas
            window.location.href = 'index_5.php'; 
        }
    </script>
    
</body>
</html>