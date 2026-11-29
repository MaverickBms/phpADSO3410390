<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion str_replace</title>
</head>
<body>
    <h1>Ejercicio 16</h1>
    <h3>Enunciado:</h3>
    <p>Reemplazar la letra "a" por "@", la letra "e" por 3 y la letra "i" por 1.</p>

    <h3>Solución:</h3>
    <?php 

    $frase = "Mi nombre es Juan Jose";
    $frase = str_replace("a", "@", $frase);
    $frase = str_replace("e", "3", $frase);
    $frase = str_replace("i", "1", $frase);
    echo $frase;
    ?>
</body>
</html>