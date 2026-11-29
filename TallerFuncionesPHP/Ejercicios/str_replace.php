<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion str_replace</title>
</head>
<body>

<h1>Ejercicio 11</h1>
<h2>Enunciado:</h2>
<p>En la siguiente frase, reemplazar las vocales minúsculas por vocales mayúsculas. “PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.” </p>

<p>Solución:</p>

<?php

$frase = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";

echo str_replace(["a", "e", "i", "o", "u", "á", "é", "í", "ó", "ú"], ["A", "E", "I", "O", "U", "Á", "É", "Í", "Ó", "Ú"], $frase);

?>

</body>
</html>
