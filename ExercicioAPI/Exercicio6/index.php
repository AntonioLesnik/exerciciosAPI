<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Posts da API</title>

<style>

body{
    font-family: Arial;
    background:#f4f4f4;
}

.post{
    background:white;
    border:1px solid #ddd;
    padding:15px;
    margin:15px 0;
    border-radius:6px;
}

h1{
    text-align:center;
}

</style>

</head>
<body>

<h1>Posts da API</h1>

<?php

$url = "https://jsonplaceholder.typicode.com/posts";

$resposta = file_get_contents($url);

$posts = json_decode($resposta, true);

$contador = 0;

foreach($posts as $post){

    // desafio extra: apenas posts do userId 1
    if($post["userId"] == 1){

        echo "<div class='post'>";

        echo "<strong>ID:</strong> ".htmlspecialchars($post["id"])."<br>";
        echo "<strong>Título:</strong> ".htmlspecialchars($post["title"])."<br><br>";
        echo "<strong>Conteúdo:</strong><br>".htmlspecialchars($post["body"]);

        echo "</div>";

        $contador++;

        // limitar a 10 posts
        if($contador == 10){
            break;
        }

    }

}

?>

</body>
</html>