<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Usuários da API</title>

<style>

body{
    font-family: Arial;
    background:#f4f4f4;
}

.container{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.usuario{
    background:white;
    border:1px solid #ddd;
    padding:15px;
    width:250px;
    border-radius:8px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.usuario h3{
    margin-top:0;
}

</style>

</head>
<body>

<h1>Lista de Usuários</h1>

<div class="container">

<?php

$url = "https://jsonplaceholder.typicode.com/users";

$resposta = file_get_contents($url);

$usuarios = json_decode($resposta, true);

foreach($usuarios as $usuario){

    echo "<div class='usuario'>";

    echo "<h3>".htmlspecialchars($usuario["name"])."</h3>";

    echo "<p><strong>Email:</strong> ".htmlspecialchars($usuario["email"])."</p>";

    echo "<p><strong>Telefone:</strong> ".htmlspecialchars($usuario["phone"])."</p>";

    echo "<p><strong>Cidade:</strong> ".htmlspecialchars($usuario["address"]["city"])."</p>";

    echo "</div>";

}

?>

</div>

</body>
</html>