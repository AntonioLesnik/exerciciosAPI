<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Consulta de CEP</title>

<style>

body{
    font-family: Arial;
}

table{
    border-collapse: collapse;
    margin-top:20px;
}

th, td{
    border:1px solid #ccc;
    padding:8px;
}

th{
    background:#eee;
}

</style>

</head>
<body>

<h2>Consultar CEP</h2>

<form method="POST">

CEP:<br>
<input type="text" name="cep">
<br><br>

<button type="submit" name="buscar">Buscar</button>

</form>

<?php

$arquivo = "consultas.json";

if(isset($_POST["buscar"])){

    $cep = trim($_POST["cep"]);

    if($cep == ""){

        echo htmlspecialchars("Digite um CEP!");

    }else{

        $url = "https://viacep.com.br/ws/$cep/json/";

        $resposta = file_get_contents($url);

        $dados = json_decode($resposta, true);

        if(isset($dados["erro"])){

            echo htmlspecialchars("CEP não encontrado.");

        }else{

            echo "<h3>Endereço encontrado</h3>";

            echo "Logradouro: ".htmlspecialchars($dados["logradouro"])."<br>";
            echo "Bairro: ".htmlspecialchars($dados["bairro"])."<br>";
            echo "Cidade: ".htmlspecialchars($dados["localidade"])."<br>";
            echo "Estado: ".htmlspecialchars($dados["uf"])."<br>";

            $novaConsulta = [
                "cep" => $cep,
                "logradouro" => $dados["logradouro"],
                "bairro" => $dados["bairro"],
                "cidade" => $dados["localidade"],
                "estado" => $dados["uf"],
                "data" => date("d/m/Y H:i:s")
            ];

            if(file_exists($arquivo)){
                $historico = json_decode(file_get_contents($arquivo), true);
            }else{
                $historico = [];
            }

            $historico[] = $novaConsulta;

            file_put_contents($arquivo, json_encode($historico, JSON_PRETTY_PRINT));

        }

    }

}

?>

<h2>Histórico de consultas</h2>

<?php

if(file_exists($arquivo)){

    $historico = json_decode(file_get_contents($arquivo), true);

    if(!empty($historico)){

        echo "<table>";
        echo "<tr>
                <th>CEP</th>
                <th>Logradouro</th>
                <th>Bairro</th>
                <th>Cidade</th>
                <th>Estado</th>
                <th>Data</th>
              </tr>";

        foreach($historico as $consulta){

            echo "<tr>";

            echo "<td>".htmlspecialchars($consulta["cep"])."</td>";
            echo "<td>".htmlspecialchars($consulta["logradouro"])."</td>";
            echo "<td>".htmlspecialchars($consulta["bairro"])."</td>";
            echo "<td>".htmlspecialchars($consulta["cidade"])."</td>";
            echo "<td>".htmlspecialchars($consulta["estado"])."</td>";
            echo "<td>".htmlspecialchars($consulta["data"])."</td>";

            echo "</tr>";

        }

        echo "</table>";

    }else{

        echo "Nenhuma consulta realizada.";

    }

}

?>

</body>
</html>