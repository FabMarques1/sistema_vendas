# Sistema de Vendas

Projeto didático em **PHP** e **MySQL** que consulta o banco `db_sistema_vendas` e exibe os dados em páginas web: listagem de produtos e relatórios SQL (DQL).

## Tecnologias

- PHP (extensão `mysqli`)
- MySQL / MariaDB
- HTML e CSS puros
- Servidor local como XAMPP, WAMP ou o servidor embutido do PHP

## Estrutura

```
sistema_vendas/
├── v1/
│   ├── conexao.php     # Conexão com o banco (mysqli_connect)
│   └── index.php       # Lista de produtos com categoria
└── v2/
    ├── config/
    │   └── conexao.php # Conexão com o banco (orientada a objetos)
    ├── index.php       # Listagem de produtos
    ├── relatorio.php   # Exibe os 5 relatórios na mesma página
    └── relatorios.php  # Central de relatórios: executa um relatório por vez (?rel=1 a 5)
```

- **v1**: versão inicial, com a consulta `SELECT` + `INNER JOIN` entre produtos e categorias.
- **v2**: versão organizada, com a conexão em `config/` e os relatórios SQL.

## Banco de dados

O repositório **não inclui o script SQL**. O código espera o banco `db_sistema_vendas` com estas tabelas, deduzidas das consultas:

| Tabela | Colunas usadas |
|---|---|
| `tbl_categorias` | `id`, `nome` |
| `tbl_produtos` | `id`, `nome`, `preco`, `quantidade`, `id_categoria` |
| `tbl_clientes` | `id`, `nome` |
| `tbl_vendedores` | `id`, `nome`, `percentual_comissao` |
| `tbl_pedidos` | `id`, `id_cliente`, `id_vendedor`, `situacao` |

## Relatórios (v2)

| # | Relatório | Conceito SQL |
|---|---|---|
| 1 | Produtos com preço acima de R$ 500,00 | `WHERE` + `ORDER BY` |
| 2 | Produtos com o nome da categoria | `INNER JOIN` (2 tabelas) |
| 3 | Pedidos com cliente e vendedor | `INNER JOIN` (3 tabelas) |
| 4 | Estoque e preço médio por categoria | `COUNT`, `SUM`, `AVG` + `GROUP BY` |
| 5 | Vendedores com 3 ou mais pedidos | `GROUP BY` + `HAVING` |

## Como executar

1. Instale o PHP e o MySQL (ou use o XAMPP/WAMP).
2. Crie o banco `db_sistema_vendas` e as tabelas acima, com alguns dados de teste.
3. Ajuste usuário e senha do MySQL em `v1/conexao.php` e `v2/config/conexao.php`.
4. Coloque a pasta do projeto no diretório do servidor (ex.: `htdocs`) ou, dentro da pasta `v2`, rode:

   ```bash
   php -S localhost:8000
   ```

5. Acesse no navegador:
   - v1: `http://localhost:8000/v1/index.php` (rodando o servidor na raiz do projeto)
   - v2: `http://localhost:8000/index.php` e `http://localhost:8000/relatorios.php`
