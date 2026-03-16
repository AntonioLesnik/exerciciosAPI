<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cadastro de Alunos</title>
</head>
<body>

<h2>Cadastro de Alunos</h2>

<form method="POST">

Nome do aluno:<br>
<input type="text" name="nome"><br><br>

Idade:<br>
<input type="number" name="idade"><br><br>

Curso:<br>
<input type="text" name="curso"><br><br>

<button type="submit" name="cadastrar">Cadastrar</button>

</form>

<?php

if (isset($_POST["cadastrar"])) {

    $nome = trim($_POST["nome"]);
    $idade = trim($_POST["idade"]);
    $curso = trim($_POST["curso"]);

    if ($nome == "" || $idade == "" || $curso == "") {

        echo "<p>" . htmlspecialchars("Preencha todos os campos!") . "</p>";

    } else {

        $novoAluno = [
            "nome" => $nome,
            "idade" => $idade,
            "curso" => $curso
        ];

        $arquivo = "alunos.json";

        if (file_exists($arquivo)) {
            $dados = json_decode(file_get_contents($arquivo), true);
        } else {
            $dados = [];
        }

        $dados[] = $novoAluno;

        file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT));

        echo "<p>" . htmlspecialchars("Aluno cadastrado com sucesso!") . "</p>";
    }
}

?>

</body>
</html>