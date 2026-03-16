<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
</head>
<body>

<h1>Lista de Produtos</h1>

<?php

$json = file_get_contents("produtos.json");

$produtos = json_decode($json, true);

foreach ($produtos as $produto) {

    echo "<p>";
    echo "<strong>Nome:</strong> " . $produto["nome"] . "<br>";
    echo "<strong>Preço:</strong> R$ " . $produto["preco"] . "<br>";
    echo "<strong>Categoria:</strong> " . $produto["categoria"];
    echo "</p>";

    echo "<hr>";
}

?>

</body>
</html>