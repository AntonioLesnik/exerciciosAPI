<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Lista de Alunos</title>

<style>
table{
    border-collapse: collapse;
    width: 50%;
}

th, td{
    border:1px solid black;
    padding:8px;
    text-align:center;
}

th{
    background-color:#f2f2f2;
}
</style>

</head>
<body>

<h2>Alunos Cadastrados</h2>

<?php

$arquivo = "alunos.json";

if(file_exists($arquivo)){

    $json = file_get_contents($arquivo);

    $alunos = json_decode($json, true);

    if(!empty($alunos)){

        echo "<table>";
        echo "<tr>";
        echo "<th>Nome</th>";
        echo "<th>Idade</th>";
        echo "<th>Curso</th>";
        echo "</tr>";

        foreach($alunos as $aluno){

            echo "<tr>";
            echo "<td>".$aluno["nome"]."</td>";
            echo "<td>".$aluno["idade"]."</td>";
            echo "<td>".$aluno["curso"]."</td>";
            echo "</tr>";

        }

        echo "</table>";

    }else{
        echo "Nenhum aluno cadastrado.";
    }

}else{
    echo "Arquivo alunos.json não encontrado.";
}

?>

</body>
</html>