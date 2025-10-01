<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Contactos - AL</title>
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
        width:120%;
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
        justify-content:space-between;
        width:45%;
        padding:10px 20px;
        gap:45px;
    }
    .container-1{
        margin:auto;
        align-items:center;
    }
    .container-2{
        margin:auto;
        align-items:center;
    }
    button{
        margin:auto;
        display:block;
        padding:10px;
        background:blueviolet;
        color:white;
        font-size:15px;
        border:none;
        border-radius:6px;
        max-width:300px;
        width: 150px;
        cursor:pointer;
    }
</style>
<body>
    <div class="content">

    <h2>Seja Bem-vindo a  Lista de Contactos</h2>
   <div class="container">
   <div class="container-2">
        <img src="people.png" alt="people">
    </div>
    <div class="container-1">
        <p>Aqui, é onde eu guardo os meus contactos, 
            desde os mais novos aos mais antigos, afim de
             não se perderem facilmente!</p>
    </div>
</div>
<form action="listar.php">
<button type="submit">Acessar</button>
</form>
</div>
    
</body>
</html>