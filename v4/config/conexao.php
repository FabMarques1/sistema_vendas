<?php

    try{
        $host = "localhost";
        $user = "root";
        $pass = "&tec77@info!";
        $db = "db_sistema_vendas";

        $conn = new MySQLi($host, $user, $pass, $db);

        mysqli_set_charset($conn, "utf8mb4");
    } catch (mysqli_sql_exception){
        echo "Erro na conexão com o banco de dados!";
    }
    
?>