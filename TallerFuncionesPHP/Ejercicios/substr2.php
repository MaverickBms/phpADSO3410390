<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion substr</title>
</head>
<body>
    <h1>Ejercicio 19</h1>
    <h3>Enunciado:</h3>
    <p>Mostrar los últimos 4 caracteres del nombre.</p>

    <h3>Solución:</h3>
    <?php 

    $frase = "Mi nombre es Juan Jose";
    echo $frase;
    echo "<br>";
    echo "Los ultimos 4 caracteres son: " . substr($frase , -4); // El -4 indica que quiero mostrar los ultimos 4 caracteres

    ?>
</body>
</html>