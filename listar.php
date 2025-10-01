<?php
 include "conexao.php";
    $erro = '';

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nome = $_POST['nome'];
        $telefone = $_POST['telefone'];

        $sql = "INSERT INTO contacto (nome, telefone) VALUES('$nome','$telefone')";

        if($conexao->query($sql) === TRUE){
            header("Location:listar.php");
        }
        else{
            echo "<p style='color:red;'>Contacto já gravado!</p>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Contactos</title>
</head>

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
        margin:20px 10px;
        display:flex;
        justify-content:space-around;
        width:45%;
        padding:10px 20px;
        gap:20px;
    }
    .container-1{
        margin:auto;
        align-items:center;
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
<body>
    <div class="content">
        <h2>Listar Contactos</h2>
        <div class="container">
            <div class="container-1">
    <form action="" method="post">
        <input type="text" name="nome" placeholder="Nome Completo" required>
        <input type="tel" minlength="9" name="telefone" placeholder="Número de Telefone" required>
        <button type="submit">Adicionar</button>
    </form>
    </div>
    <div class="container-2">
        <table>
            <tr>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </table>
        <?php 
        $sql = "SELECT * FROM contacto";
        $result = $conexao->query($sql);

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo '<table>';
                echo "<tr>";
                echo "<td>".$row["nome"]."";
                echo '<td>'.$row["telefone"]."</td>";
                echo "<td class='action-links'>
                <a class='alterar' href='update.php?id=".$row["id"]."' >Alterar</a> 
                <a class='apagar' href='delete.php?id=".$row["id"]."'>Apagar</a>
                </td>";
                echo '</tr>';
                echo '</table>';
            }
        }
        else{
            echo "<tr>
            <td colspan='4'>Nenhum contacto gravado!<tr>
            </tr>";
        }


        
        ?>
    </div>
    </div>
    </div>
    <?php if($erro): ?>
        <p style="color:red;"><?php echo $erro; ?></p>
    <?php endif;?>
</body>
</html>