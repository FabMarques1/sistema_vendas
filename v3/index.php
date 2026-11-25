<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>ETEC - Sistema de Vendas (Início)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; }
        .container { max-width: 700px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; }
        
        /* Estilo do botão que leva para a página de relatórios */
        .btn-relatorios {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn-relatorios:hover { background-color: #218838; }

        form { display: flex; flex-direction: column; gap: 10px; }
        input, button { padding: 10px; font-size: 14px; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #007bff; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h1>Sistema de Vendas - ETEC</h1>
    <p>Ambiente de laboratório para integração <strong>PHP + MySQL</strong>.</p>

    <!-- BOTÃO DE NAVEGAÇÃO PARA A PÁGINA DE RELATÓRIOS -->
    <a href="relatorio.php" class="btn-relatorios">📊 Acessar Página de Relatórios SQL</a>

    <hr>

    <!-- FORMULÁRIO SIMPLES DE CADASTRO (DML - INSERT) -->
    <h2>Cadastrar Novo Produto</h2>
    <form action="inserir.php" method="POST">
        <label>Nome do Produto:</label>
        <input type="text" name="nome" placeholder="Ex: Teclado Mecânico" required>

        <label>Preço Unitário (R$):</label>
        <input type="number" step="0.01" name="preco" placeholder="Ex: 150.00" required>

        <label>Quantidade em Estoque:</label>
        <input type="number" name="quant" placeholder="Ex: 20" required>

        <label>Código da Categoria (ID):</label>
        <input type="number" name="tbl_categoria_id" placeholder="Ex: 1" required>

        <button type="submit">Salvar Produto no Banco</button>
    </form>
</div>

</body>
</html>