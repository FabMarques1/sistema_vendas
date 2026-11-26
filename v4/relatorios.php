<?php
// ============================================================================
// CENTRAL DE RELATÓRIOS SOB DEMANDA - VERSÃO CORRIGIDA (relatorios.php)
// ============================================================================

// 1. Conecta ao banco de dados MySQL
require_once __DIR__ . "/config/conexao.php";

// 2. Captura o número do relatório enviado pela URL (?rel=1, ?rel=2, etc.)
$rel = isset($_GET['rel']) ? $_GET['rel'] : '';

// 3. Variáveis de controle (começam vazias para garantir que APENAS UM rode)
$titulo    = "";
$descricao = "";
$sql       = "";

// 4. Estrutura condicional simples (if / elseif) para definir a consulta escolhida
if ($rel == '1') {
    $titulo    = "Relatório 1: Produtos de Alto Valor (DQL Simples)";
    $descricao = "Filtra apenas itens da tabela tbl_produtos com preço acima de R$ 500,00 usando WHERE e ORDER BY.";
    $sql       = "SELECT id AS 'Código', nome AS 'Produto', preco AS 'Preço (R$)', quantidade AS 'Estoque' 
                  FROM tbl_produtos 
                  WHERE preco > 500.00 
                  ORDER BY preco DESC";

} elseif ($rel == '2') {
    $titulo    = "Relatório 2: Catálogo por Categoria (INNER JOIN)";
    $descricao = "Cruza tbl_produtos com tbl_categoria através da chave estrangeira tbl_categoria_id.";
    $sql       = "SELECT p.id AS 'Código', p.nome AS 'Produto', c.nome AS 'Categoria', p.preco AS 'Preço (R$)', p.quantidade AS 'Estoque' 
                  FROM tbl_produtos p 
                  INNER JOIN tbl_categorias c ON p.id = c.id
                  ORDER BY c.nome ASC, p.nome ASC";

} elseif ($rel == '3') {
    $titulo    = "Relatório 3: Histórico de Pedidos (INNER JOIN com 3 Tabelas)";
    $descricao = "Relaciona tbl_pedidos, tbl_clientes e tbl_vendedores para substituir os IDs pelos nomes reais.";
    $sql       = "SELECT ped.id AS 'Nº Pedido', cli.nome AS 'Cliente', vend.nome AS 'Vendedor', ped.situacao AS 'Status' 
                  FROM tbl_pedidos ped 
                  INNER JOIN tbl_clientes cli ON ped.id_cliente = cli.id 
                  INNER JOIN tbl_vendedores vend ON ped.id_vendedor = vend.id 
                  ORDER BY ped.id DESC";

} elseif ($rel == '4') {
    $titulo    = "Relatório 4: Resumo de Estoque por Categoria (JOIN + Agregação + GROUP BY)";
    $descricao = "Agrupa os produtos por categoria e aplica as funções agregadas COUNT, SUM e AVG.";
    $sql       = "SELECT c.nome AS 'Categoria', 
                         COUNT(p.id) AS 'Qtd. Produtos', 
                         SUM(p.quantidade) AS 'Total em Estoque', 
                         ROUND(AVG(p.preco), 2) AS 'Preço Médio (R$)' 
                  FROM tbl_categorias c 
                  INNER JOIN tbl_produtos p ON c.id = p.id_categoria
                  GROUP BY c.id, c.nome 
                  ORDER BY SUM(p.quantidade) DESC";

} elseif ($rel == '5') {
    $titulo    = "Relatório 5: Vendedores Destaque (JOIN + GROUP BY + HAVING)";
    $descricao = "Conta o total de pedidos por vendedor e usa HAVING para filtrar quem realizou 3 ou mais vendas.";
    $sql       = "SELECT v.nome AS 'Vendedor',
                         v.percentual_comissao AS 'Comissão (%)', 
                         COUNT(ped.id) AS 'Total de Pedidos' 
                  FROM tbl_vendedores v 
                  INNER JOIN tbl_pedidos ped ON v.id = ped.id_vendedor 
                  GROUP BY v.id, v.nome, v.percentual_comissao 
                  HAVING COUNT(ped.id) >= 3 
                  ORDER BY COUNT(ped.id) DESC";
}
elseif ($rel == '6') {
    $titulo    = "Relatório 6: Situação dos produtos";
    $descricao = "Mostra a situação do estoque de cada produto cadastrado.";
    $sql       = "SELECT 
                    nome AS 'produto', 
                    preco AS 'valor', 
                    quantidade AS 'estoque', 
                    fn_estado_estoque(quantidade) AS 'situacao' 
                FROM tbl_produtos";
}
elseif ($rel == '7') {
    $num = 0.10;
    $titulo    = "Relatório 7: Desconto dos produtos";
    $descricao = "Mostra o desconto dos produtos com um valor predefinido.";
    $sql       = "SELECT
                    nome AS 'produto',
                    preco AS 'valor',
                    fn_simular_desconto(preco, $num) AS 'desconto'
                FROM tbl_produtos";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>ETEC - Relatórios Gerenciais</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        h2 { color: #0056b3; margin-top: 20px; border-bottom: 2px solid #0056b3; padding-bottom: 5px; }
        .descricao { color: #555; font-size: 14px; margin-bottom: 10px; }

        /* Botão voltar */
        .btn-voltar { display: inline-block; background-color: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-voltar:hover { background-color: #5a6268; }

        /* Menu de botões */
        .menu-relatorios { display: flex; flex-wrap: wrap; gap: 10px; margin: 20px 0; padding: 15px; background-color: #e9ecef; border-radius: 6px; }
        .btn-rel { background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: bold; }
        .btn-rel:hover { background-color: #0056b3; }
        .btn-ativo { background-color: #28a745; }

        /* Caixa que mostra o SQL executado */
        .sql-box { background-color: #272822; color: #f8f8f2; padding: 12px; border-radius: 5px; font-family: monospace; font-size: 13px; margin-bottom: 15px; overflow-x: auto; }

        /* Tabela dinâmica */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 14px; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .aviso { padding: 20px; background-color: #fff3cd; border: 1px solid #ffeeba; color: #856404; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="btn-voltar">⬅ Voltar para o Início</a>
    <h1>📊 Central de Relatórios Gerenciais</h1>
    <p>Clique em um botão abaixo para executar <strong>apenas a consulta selecionada</strong> no MySQL:</p>

    <!-- MENU DE BOTÕES -->
    <div class="menu-relatorios">
        <a href="relatorios.php?rel=1" class="btn-rel <?php if($rel == '1') echo 'btn-ativo'; ?>">1. Produtos > R$ 500</a>
        <a href="relatorios.php?rel=2" class="btn-rel <?php if($rel == '2') echo 'btn-ativo'; ?>">2. Produtos e Categorias</a>
        <a href="relatorios.php?rel=3" class="btn-rel <?php if($rel == '3') echo 'btn-ativo'; ?>">3. Histórico de Pedidos</a>
        <a href="relatorios.php?rel=4" class="btn-rel <?php if($rel == '4') echo 'btn-ativo'; ?>">4. Estoque por Categoria</a>
        <a href="relatorios.php?rel=5" class="btn-rel <?php if($rel == '5') echo 'btn-ativo'; ?>">5. Vendedores Destaque</a>
        <a href="relatorios.php?rel=6" class="btn-rel <?php if($rel == '6') echo 'btn-ativo'; ?>">6. Situação dos produtos</a>
        <a href="relatorios.php?rel=7" class="btn-rel <?php if($rel == '7') echo 'btn-ativo'; ?>">7. Desconto dos produtos</a>
    </div>

    <hr>

    <!-- ÁREA DE RESULTADO ÚNICO -->
    <?php
    // Só executa no banco se a variável $sql foi preenchida por algum botão
    if ($sql != "") {
        $resultado = mysqli_query($conn, $sql);
        
        echo "<h2>$titulo</h2>";
        echo "<p class='descricao'>$descricao</p>";
        echo "<div class='sql-box'><strong>Comando SQL executado:</strong> $sql</div>";

        // Verifica se a consulta retornou alguma linha
        if (mysqli_num_rows($resultado) > 0) {
            echo "<table>";
            
            // Monta o cabeçalho da tabela automaticamente usando os apelidos (AS) do SELECT
            echo "<thead><tr>";
            $campos = mysqli_fetch_fields($resultado);
            foreach ($campos as $campo) {
                echo "<th>" . $campo->name . "</th>";
            }
            echo "</tr></thead>";

            // Preenche as linhas com os dados retornados pelo MySQL
            echo "<tbody>";
            while ($linha = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                foreach ($linha as $valor) {
                    echo "<td>" . htmlspecialchars($valor) . "</td>";
                }
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<div class='aviso'>A consulta foi executada com sucesso, mas não encontrou registros para esses critérios.</div>";
        }
    } else {
        // Mensagem exibida quando a página abre pela primeira vez (sem clicar em nenhum botão)
        echo "<div class='aviso'>👆 <strong>Aguardando seleção:</strong> Clique em um dos 5 botões acima para gerar o relatório.</div>";
    }
    ?>
</div>

</body>
</html>

<?php
// Encerra a conexão com o MySQL
mysqli_close($conn);
?>