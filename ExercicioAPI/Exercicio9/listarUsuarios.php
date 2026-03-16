<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Lista de Usuários</title>

<style>

.usuario{
    border:1px solid #ccc;
    padding:15px;
    margin:10px;
    width:250px;
}

</style>

</head>
<body>

<h2>Usuários salvos</h2>

<?php

$arquivo = "usuarios_api.json";

if(file_exists($arquivo)){

    $json = file_get_contents($arquivo);

    $usuarios = json_decode($json, true);

    foreach($usuarios as $usuario){

        echo "<div class='usuario'>";

        echo "<strong>Nome:</strong> ".htmlspecialchars($usuario["name"])."<br>";
        echo "<strong>Email:</strong> ".htmlspecialchars($usuario["email"])."<br>";
        echo "<strong>Telefone:</strong> ".htmlspecialchars($usuario["phone"])."<br>";
        echo "<strong>Cidade:</strong> ".htmlspecialchars($usuario["address"]["city"]);

        echo "</div>";

    }

}else{

    echo "Arquivo usuarios_api.json não encontrado.";

}

?>

</body>
</html>