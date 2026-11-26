<?php
// ============================================================================
// PÁGINA DE RELATÓRIOS ANALÍTICOS (relatorios.php)
// ============================================================================

// 1. Conecta ao banco de dados
require_once "config/conexao.php";

// A conexão é criada por conexao.php e fica disponível no escopo global.
// Uso explícito de $GLOBALS evita avisos de variável indefinida em ambientes de análise.
if (!isset($GLOBALS['conn']) || !($GLOBALS['conn'] instanceof mysqli)) {
    die("Erro: não foi possível estabelecer a conexão com o banco de dados.");
}
$conexao = $GLOBALS['conn'];

// ----------------------------------------------------------------------------
// RELATÓRIO 1: CONSULTA SIMPLES (Uma tabela, filtro WHERE e ORDER BY)
// Objetivo: Listar produtos com preço acima de R$ 500,00 ordenados pelo valor
// ----------------------------------------------------------------------------
$sql1 = "SELECT id, nome, preco, quantidade 
         FROM tbl_produtos 
         WHERE preco > 500.00 
         ORDER BY preco DESC";
$res1 = mysqli_query($conexao, $sql1);

// ----------------------------------------------------------------------------
// RELATÓRIO 2: JUNÇÃO SIMPLES (INNER JOIN entre 2 tabelas)
// Objetivo: Exibir os produtos e o nome da sua respectiva categoria
// ----------------------------------------------------------------------------
$sql2 = "SELECT p.id, p.nome AS produto, c.nome AS categoria, p.preco, p.quantidade
         FROM tbl_produtos p
         INNER JOIN tbl_categorias c ON p.id_categoria = c.id
         ORDER BY c.nome ASC, p.nome ASC";
$res2 = mysqli_query($conexao, $sql2);

// ----------------------------------------------------------------------------
// RELATÓRIO 3: JUNÇÃO MÚLTIPLA (INNER JOIN entre 3 tabelas)
// Objetivo: Mostrar os pedidos com o nome do cliente e do vendedor
// ----------------------------------------------------------------------------
$sql3 = "SELECT ped.id AS num_pedido, cli.nome AS cliente, vend.nome AS vendedor, ped.situacao 
         FROM tbl_pedidos ped
         INNER JOIN tbl_clientes cli ON ped.id_cliente = cli.id
         INNER JOIN tbl_vendedores vend ON ped.id_vendedor = vend.id
         ORDER BY ped.id DESC";
$res3 = mysqli_query($conexao, $sql3);

// ----------------------------------------------------------------------------
// RELATÓRIO 4: JUNÇÃO + FUNÇÕES AGREGADAS + GROUP BY
// Objetivo: Resumo de produtos, estoque total e média de preço por categoria[cite: 3, 12]
// ----------------------------------------------------------------------------
$sql4 = "SELECT c.nome AS categoria, 
                COUNT(p.id) AS qtd_produtos, 
                SUM(p.quantidade) AS total_estoque, 
                AVG(p.preco) AS media_preco
         FROM tbl_categorias c
         INNER JOIN tbl_produtos p ON c.id = p.id_categoria
         GROUP BY c.id, c.nome
         ORDER BY total_estoque DESC";
$res4 = mysqli_query($conexao, $sql4);

// ----------------------------------------------------------------------------
// RELATÓRIO 5: JUNÇÃO + AGREGAÇÃO + GROUP BY + HAVING (Nível Avançado)
// Objetivo: Ranking de vendedores que realizaram 3 ou mais pedidos[cite: 3, 12]
// ----------------------------------------------------------------------------
$sql5 = "SELECT v.nome AS vendedor, 
                v.percentual_comissao, 
                COUNT(ped.id) AS total_pedidos
         FROM tbl_vendedores v
         INNER JOIN tbl_pedidos ped ON v.id = ped.id_vendedor
         GROUP BY v.id, v.nome, v.percentual_comissao
         HAVING COUNT(ped.id) >= 3
         ORDER BY total_pedidos DESC";
$res5 = mysqli_query($conexao, $sql5);

// Status do Estoque por função
$sql6 = "SELECT 
            nome AS 'produto', 
            preco AS 'valor', 
            quantidade AS 'estoque', 
            fn_estado_estoque(quantidade) AS 'situacao' 
        FROM tbl_produtos";
$res6 = mysqli_query($conexao, $sql6);

$num = 0.10;

// Desconto dos produtos
$sql7 = "SELECT
            nome AS 'produto',
            preco AS 'valor',
            fn_simular_desconto(preco, $num) AS 'desconto'
        FROM tbl_produtos";
$res7 = mysqli_query($conexao, $sql7);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>ETEC - Relatórios Gerenciais SQL</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        h2 { color: #0056b3; margin-top: 35px; border-bottom: 2px solid #0056b3; padding-bottom: 5px; }
        .descricao { color: #555; font-size: 14px; margin-bottom: 10px; }
        
        /* Botão para voltar à página inicial */
        .btn-voltar {
            display: inline-block;
            background-color: #6c757d;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn-voltar:hover { background-color: #5a6268; }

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

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 14px; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="btn-voltar">⬅ Voltar para o Início</a>
    <h1>📊 Central de Relatórios do Sistema de Vendas</h1>
    <p>Estes relatórios demonstram diferentes níveis de consultas <strong>DQL (SELECT)</strong> no MySQL[cite: 8].</p>

    <!-- BOTÃO DE NAVEGAÇÃO PARA A PÁGINA DE RELATÓRIOS -->
    <a href="relatorios.php" class="btn-relatorios">📊 Acessar Página de Relatórios SQL</a>

    <hr>

    <!-- ==================================================================== -->
    <!-- EXIBIÇÃO DO RELATÓRIO 1                                              -->
    <!-- ==================================================================== -->
    <h2>1. Produtos de Alto Valor (Consulta Simples com WHERE e ORDER BY)</h2>
    <p class="descricao">Busca apenas na tabela <code>tbl_produtos</code> itens com preço superior a R$ 500,00[cite: 3, 8].</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Produto</th>
                <th>Preço</th>
                <th>Estoque</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($res1)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nome']; ?></td>
                    <td>R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo $row['quantidade']; ?> un.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- ==================================================================== -->
    <!-- EXIBIÇÃO DO RELATÓRIO 2                                              -->
    <!-- ==================================================================== -->
    <h2>2. Catálogo Geral por Categoria (INNER JOIN Simples)</h2>
    <p class="descricao">Cruza <code>tbl_produtos</code> com <code>tbl_categoria</code> para exibir o nome da categoria[cite: 3, 14].</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($res2)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['produto']; ?></td>
                    <td><strong><?php echo $row['categoria']; ?></strong></td>
                    <td>R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo $row['quantidade']; ?> un.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- ==================================================================== -->
    <!-- EXIBIÇÃO DO RELATÓRIO 3                                              -->
    <!-- ==================================================================== -->
    <h2>3. Histórico de Pedidos (INNER JOIN com 3 Tabelas)</h2>
    <p class="descricao">Une <code>tbl_pedidos</code>, <code>tbl_clientes</code> e <code>tbl_vendedores</code> numa única visão[cite: 3, 14].</p>
    <table>
        <thead>
            <tr>
                <th>Nº Pedido</th>
                <th>Cliente</th>
                <th>Vendedor Responsável</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($res3)) { ?>
                <tr>
                    <td>#<?php echo $row['num_pedido']; ?></td>
                    <td><?php echo $row['cliente']; ?></td>
                    <td><?php echo $row['vendedor']; ?></td>
                    <td><?php echo $row['situacao']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- ==================================================================== -->
    <!-- EXIBIÇÃO DO RELATÓRIO 4                                              -->
    <!-- ==================================================================== -->
    <h2>4. Resumo de Estoque por Categoria (JOIN + COUNT, SUM, AVG + GROUP BY)</h2>
    <p class="descricao">Agrupa os produtos por categoria e calcula totais e médias de preço[cite: 3, 12, 14].</p>
    <table>
        <thead>
            <tr>
                <th>Categoria</th>
                <th>Qtd. de Produtos</th>
                <th>Total de Itens em Estoque</th>
                <th>Preço Médio</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($res4)) { ?>
                <tr>
                    <td><strong><?php echo $row['categoria']; ?></strong></td>
                    <td><?php echo $row['qtd_produtos']; ?> tipos</td>
                    <td><?php echo $row['total_estoque']; ?> unidades</td>
                    <td>R$ <?php echo number_format($row['media_preco'], 2, ',', '.'); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- ==================================================================== -->
    <!-- EXIBIÇÃO DO RELATÓRIO 5                                              -->
    <!-- ==================================================================== -->
    <h2>5. Vendedores Destaque (JOIN + COUNT + GROUP BY + HAVING)</h2>
    <p class="descricao">Conta os pedidos por vendedor e filtra (<code>HAVING</code>) apenas quem tem 3 ou mais vendas[cite: 3, 12, 14].</p>
    <table>
        <thead>
            <tr>
                <th>Vendedor</th>
                <th>Comissão (%)</th>
                <th>Total de Pedidos Realizados</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($res5)) { ?>
                <tr>
                    <td><strong><?php echo $row['vendedor']; ?></strong></td>
                    <td><?php echo number_format($row['percentual_comissao'], 2, ',', '.'); ?>%</td>
                    <td><?php echo $row['total_pedidos']; ?> pedidos</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- ==================================================================== -->
    <!-- EXIBIÇÃO DO RELATÓRIO 6                                              -->
    <!-- ==================================================================== -->
    <h2>6. Status de cada estoque</h2>
    <p class="descricao">Mostra o status do estoque por casos (0, 30 ou mais).</p>
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Valor</th>
                <th>Estoque</th>
                <th>Situação</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($res6)) { ?>
                <tr>
                    <td><strong><?php echo $row['produto']; ?></strong></td>
                    <td><?php echo $row['valor']; ?></td>
                    <td><?php echo $row['estoque']; ?></td>
                    <td><?php echo $row['situacao']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- ==================================================================== -->
    <!-- EXIBIÇÃO DO RELATÓRIO 7                                              -->
    <!-- ==================================================================== -->
    <h2>7. Desconto dos produtos</h2>
    <p class="descricao">Mostra o desconto dos produtos com um valor predefinido.</p>
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Valor</th>
                <th>Estoque</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($res7)) { ?>
                <tr>
                    <td><strong><?php echo $row['produto']; ?></strong></td>
                    <td><?php echo $row['valor']; ?></td>
                    <td><?php echo $row['desconto']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>

<?php
// Encerra a conexão com o MySQL ao final da página
mysqli_close($conexao);
?>