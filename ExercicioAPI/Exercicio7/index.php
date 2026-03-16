<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Buscar País</title>

<style>

body{
    font-family: Arial;
    background:#f4f4f4;
}

.pais{
    background:white;
    border:1px solid #ddd;
    padding:20px;
    width:300px;
    border-radius:8px;
    margin-top:20px;
}

img{
    width:100px;
}

</style>

</head>
<body>

<h2>Buscar informações de um país</h2>

<form method="POST">

Digite o país:<br>
<input type="text" name="pais"><br><br>

<button type="submit" name="buscar">Buscar</button>

</form>

<?php

if(isset($_POST["buscar"])){

    $pais = trim($_POST["pais"]);

    if($pais == ""){
        echo htmlspecialchars("Digite o nome de um país!");
    }else{

        $url = "https://restcountries.com/v3.1/name/$pais";

        $resposta = @file_get_contents($url);

        if($resposta === false){

            echo htmlspecialchars("País não encontrado.");

        }else{

            $dados = json_decode($resposta, true);

            $paisInfo = $dados[0];

            echo "<div class='pais'>";

            echo "<h3>".htmlspecialchars($paisInfo["name"]["official"])."</h3>";

            echo "<p><strong>Capital:</strong> ".htmlspecialchars($paisInfo["capital"][0])."</p>";

            echo "<p><strong>Região:</strong> ".htmlspecialchars($paisInfo["region"])."</p>";

            echo "<p><strong>População:</strong> ".htmlspecialchars($paisInfo["population"])."</p>";

            echo "<img src='".htmlspecialchars($paisInfo["flags"]["png"])."'>";

            echo "</div>";

        }

    }

}

?>

</body>
</html>