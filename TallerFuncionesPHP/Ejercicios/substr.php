<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion substr</title>
</head>
<body>
    <h1>Ejercicio 8</h1>
    <h2>Enunciado:</h2>
    <p>$cadena = “Devuelve una parte del string definida por los parametros start y length.”.;</p> 
    <p>Obtener en la variable $subcadena la frase “definida por los parámetros” a partir de la variable $cadena</p>

    <p>Solución:</p>
    <?php 

    $cadena = "Devuelve una parte del string definida por los parámetros start y length.";
    $subcadena = substr($cadena, 30, 28);
    echo $subcadena;
    ?>
</body>
</html>