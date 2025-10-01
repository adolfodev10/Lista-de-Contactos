<?php
    include "conexao.php";

    $id=$_GET["id"];

    $sql = "DELETE FROM contacto WHERE id=$id";

    if($conexao->query($sql) === TRUE){
        header("Location:listar.php");
    }
    else{
        echo "Erro ao Apagar: ". $conexao->error;
    }

    $conexao->close();




?>