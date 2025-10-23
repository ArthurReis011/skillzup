<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nossos Planos - SkillzUp</title>
    <link rel="stylesheet" href="style.css" /> 
    <?php 
        // 1. INCLUI O CABEÇALHO
        include 'header.php'; 
    ?>
    <style>
        .plans-container {
            padding: 50px 20px;
            text-align: center;
            color: white;
        }
        .plans-container h1 {
            font-size: 2.5em;
            margin-bottom: 40px;
        }
        .plans-grid {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .plan-card {
            background-color: #3E3355; /* Fundo do card */
            border-radius: 8px;
            padding: 30px;
            width: 300px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        .plan-card:hover {
            border-color: #8A42DB; /* Borda roxa ao passar o mouse */
            transform: translateY(-5px);
        }
        .plan-card h2 {
            color: #8A42DB; /* Título roxo */
            font-size: 1.8em;
            margin-bottom: 15px;
        }
        .plan-card .price {
            font-size: 2.2em;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .plan-card .price span {
            font-size: 0.5em;
            font-weight: normal;
            color: #C4B4E0;
        }
        .plan-card ul {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            text-align: left;
            color: #C4B4E0;
        }
        .plan-card li {
            margin-bottom: 10px;
        }
        .btn-plan {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #8A42DB;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-plan:hover {
            background-color: #7035B5;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="plans-container">
        <h1>Escolha o plano ideal para você</h1>
        
        <div class="plans-grid">
            <div class="plan-card">
                <h2>Mensal</h2>
                <div class="price">R$ 29,90 <span>/mês</span></div>
                <ul>
                    <li>✅ Acesso ilimitado</li>
                    <li>✅ Chat com IA</li>
                    <li>✅ Novos cursos todo mês</li>
                </ul>
                <a href="pagamento.php?plano=mensal" class="btn-plan">Assinar Agora</a>
            </div>

            <div class="plan-card" style="border-color: #8A42DB;">
                <h2>Semestral</h2>
                <div class="price">R$ 149,90 <span>/semestre</span></div>
                <ul>
                    <li>✅ Acesso ilimitado</li>
                    <li>✅ Chat com IA</li>
                    <li>✅ Novos cursos todo mês</li>
                    <li>⭐ Desconto de 15%</li>
                </ul>
                <a href="pagamento.php?plano=semestral" class="btn-plan">Escolher Plano</a>
            </div>

            <div class="plan-card">
                <h2>Anual</h2>
                <div class="price">R$ 289,90 <span>/ano</span></div>
                <ul>
                    <li>✅ Acesso ilimitado</li>
                    <li>✅ Chat com IA</li>
                    <li>✅ Novos cursos todo mês</li>
                    <li>⭐ Desconto de 20%</li>
                </ul>
                <a href="pagamento.php?plano=anual" class="btn-plan">Assinar Agora</a>
            </div>
        </div>
    </main>

    <script src="script.js"></script>
    
</body>
</html>