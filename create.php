<?php
    include "conexao.php";
    include "listar.php";

    session_start();


    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];

    $nome = $conexao->real_escape_string($nome);

    $sql = "INSERT INTO contacto (nome, telefone) VALUES('$nome','$telefone') ";

    if($nome == 1){
        echo "Já existe um nome desse na lista";
    }
    if($conexao->query($sql) === TRUE){
        echo $nome;
        header("Location:listar.php");
    }
    else{
        echo "Erro: ". $sql  . "<br>" . $conexao->error;
    }

    $conexao->close();
?>