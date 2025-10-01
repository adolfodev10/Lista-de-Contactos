<?php 

    include "conexao.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $id = $_POST["id"];
        $nome = $_POST["nome"];
        $telefone = $_POST["telefone"];

        $sql = "UPDATE contacto SET nome='$nome', telefone='$telefone' WHERE id='$id'";

        if($conexao->query($sql) === TRUE){
            header("Location: listar.php");
        }
        else{
        echo "Erro de Alteração : ". $conexao->error;
        }
    }
    else{
        $id = $_GET["id"];
        $sql = "SELECT * FROM contacto WHERE id=$id";
        $result = $conexao->query($sql);
        $row = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<style>
    body{
        background:#ccc;
        font-family:'Arial',sans-serif;
        color:white;
    }
    h2{
        color:blueviolet;
        text-align:center;
        font-size:30px;
    }
    img{
        width:100%;
    }
    p{
        font-size:20px;
    }
    .content{
        background:#1c1c1c;
        max-width:90%;
        padding:30px;
        margin:auto;
        margin-top:90px;
        border-radius:20px;
        box-shadow:1px 1px 18px #1c1c1c;
    }
    .container{
        margin:auto;
        display:flex;
        justify-content:space-around;
        width:45%;
        padding:10px 20px;
        gap:20px;
    }
    .container-1{
        margin:auto;
        align-items:center;
        display:block;
    }
    input{
       padding:10px;
       max-width:500px;
       width:250px;
       display:flex;
       margin-top:3px;
       border:none;
       border-radius:6px;
       outline:none;
    }
    button{
        margin:auto;
        padding:10px;
        background:blueviolet;
        color:white;
        font-size:15px;
        border:none;
        border-radius:6px;
        max-width:300px;
        width: 270px;
        cursor:pointer;
        margin-top:3px;
    }
    table{
        width:200%;
        border:1px solid #ccc;
        text-align:end;
        border-radius:5px;
        padding:10px;
        overflow-y:auto;
    }
    table td{
        text-align:center;
    }
    th{
        text-align:center;  
    }
    a{
        text-decoration:none;
        color:white;
        font-weight:bold;
        background:red;
        padding:4px;
        border-radius:4px;

    }
    .alterar{
        background:darkcyan;
    }

</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Contacto</title>
</head>
<body>

<div class="content">
    <h2>Alterar Contacto</h2>
    <div class="container">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" placeholder="Id" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" placeholder="Nome Completo" name="nome" value="<?php echo $row["nome"]; ?>" required>
        <input type="tel" maxlength="9" name="telefone" value="<?php echo $row['telefone']; ?>" required>
        <button type="submit" >Alterar</button>
    </form>
    </div>
</div>
</body>
</html>
<?php
}
$conexao->close();
?>