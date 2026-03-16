<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Salvar API</title>
</head>
<body>

<h2>Salvar usuários da API</h2>

<?php

$url = "https://jsonplaceholder.typicode.com/users";

$resposta = file_get_contents($url);

$usuarios = json_decode($resposta, true);

$arquivo = "usuarios_api.json";

file_put_contents($arquivo, json_encode($usuarios, JSON_PRETTY_PRINT));

echo "Usuários salvos com sucesso no arquivo usuarios_api.json";

?>

<br><br>

<a href="listar_usuarios.php">Ver usuários salvos</a>

</body>
</html>