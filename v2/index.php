<?php
    // Conexão com o BD
    require_once __DIR__ . "/config/conexao.php";

    $sql = "SELECT p.id, p.nome AS produto, p.preco, p.quantidade, c.nome AS categoria
            FROM tbl_produtos p
            INNER JOIN tbl_categorias c
                ON p.id_categoria = c.id";

    $result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de produtos</title>

    <style>
        /* Estilização Moderna para a Tabela */
        .tabela-produtos {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            font-size: 14px;
            background-color: #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden; /* Garante que o border-radius afete as bordas da tabela */
        }

        .tabela-produtos th {
            background-color: #2c3e50;
            color: #ffffff;
            text-align: left;
            padding: 12px 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tabela-produtos td {
            padding: 12px 16px;
            color: #333333;
            border-bottom: 1px solid #e0e0e0;
        }

        /* Efeito Zebrado nas linhas */
        .tabela-produtos tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        /* Efeito Hover ao passar o mouse */
        .tabela-produtos tr:hover {
            background-color: #f1f4f8;
            transition: background-color 0.2s ease;
        }

        /* Alinhamentos específicos (ex: Preço e Estoque à direita) */
        .tabela-produtos td.col-preco,
        .tabela-produtos th.col-preco,
        .tabela-produtos td.col-estoque,
        .tabela-produtos th.col-estoque {
            text-align: right;
        }
    </style>
</head>
<body>
    
    <table class="tabela-produtos" align="center">
        <tr>
            <td>
                ID
            </td>
            <td>
                PRODUTO
            </td>
            <td>
                PREÇO
            </td>
            <td>
                ESTOQUE
            </td>
            <td>
                CATEGORIA
            </td>
        </tr>
        <?php foreach ($result as $row): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["produto"]; ?></td>
                <td><?php echo $row["preco"]; ?></td>
                <td><?php echo $row["quantidade"]; ?></td>
                <td><?php echo $row["categoria"]; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>