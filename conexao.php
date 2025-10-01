<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "contactos";

    $conexao = new mysqli($servername, $username, $password, $database);

    if($conexao->connect_error){
        die("Conexão Falhou".$conexao->connect_error);
    }
?>