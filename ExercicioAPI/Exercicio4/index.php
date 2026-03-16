<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Buscar CEP</title>
</head>
<body>

<h2>Buscar endereço pelo CEP</h2>

<form method="POST">

CEP:<br>
<input type="text" name="cep" placeholder="Digite o CEP"><br><br>

<button type="submit" name="buscar">Buscar</button>

</form>

<?php

if(isset($_POST["buscar"])){

    $cep = trim($_POST["cep"]);

    if($cep == ""){
        echo "<p>" . htmlspecialchars("Digite um CEP!") . "</p>";
    }else{

        $url = "https://viacep.com.br/ws/$cep/json/";

        $resposta = file_get_contents($url);

        $dados = json_decode($resposta, true);

        if(isset($dados["erro"])){

            echo "<p>" . htmlspecialchars("CEP não encontrado!") . "</p>";

        }else{

            echo "<h3>Endereço encontrado</h3>";

            echo "Logradouro: " . htmlspecialchars($dados["logradouro"]) . "<br>";
            echo "Bairro: " . htmlspecialchars($dados["bairro"]) . "<br>";
            echo "Cidade: " . htmlspecialchars($dados["localidade"]) . "<br>";
            echo "Estado: " . htmlspecialchars($dados["uf"]) . "<br>";

        }

    }

}

?>

</body>
</html>