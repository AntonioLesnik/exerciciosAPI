<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Buscar CEP com cURL</title>
</head>
<body>

<h2>Buscar endereço pelo CEP</h2>

<form method="POST">

CEP:<br>
<input type="text" name="cep"><br><br>

<button type="submit" name="buscar">Buscar</button>

</form>

<?php

if(isset($_POST["buscar"])){

    $cep = trim($_POST["cep"]);

    if($cep == ""){
        echo htmlspecialchars("Digite um CEP!");
    }else{

        $url = "https://viacep.com.br/ws/$cep/json/";

        // inicia cURL
        $curl = curl_init($url);

        // configura opções
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        // executa a requisição
        $resposta = curl_exec($curl);

        // fecha a conexão
        curl_close($curl);

        $dados = json_decode($resposta, true);

        if(isset($dados["erro"])){

            echo htmlspecialchars("CEP não encontrado.");

        }else{

            echo "<h3>Endereço encontrado</h3>";

            echo "Logradouro: ".htmlspecialchars($dados["logradouro"])."<br>";
            echo "Bairro: ".htmlspecialchars($dados["bairro"])."<br>";
            echo "Cidade: ".htmlspecialchars($dados["localidade"])."<br>";
            echo "Estado: ".htmlspecialchars($dados["uf"])."<br>";

        }

    }

}

?>

</body>
</html>