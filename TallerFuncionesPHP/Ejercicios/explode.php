<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion explode</title>
</head>
<body>

<h1>Ejercicio 10</h1>
<h2>Enunciado:</h2>
<p>Convertir el siguiente string en un arreglo. “Rosa*Juan*Pedro*Jose”. Mostrar el resultado. </p>

<p>Solución:</p>

<?php

$frase = "Rosa*Juan*Pedro*Jose";
$fraseArray = explode("*", $frase);
echo "<pre>";
print_r($fraseArray);
echo "</pre>";

?>

</body>
</html>
