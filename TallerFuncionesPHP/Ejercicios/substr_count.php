<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion strlen</title>
</head>
<body>

<h1>Ejercicio 9</h1>
<h2>Enunciado:</h2>
<p>Mostrar la cantidad de caracteres que tiene la frase.</p>
<p>El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.</p>

<p>Solución:</p>

<?php

$frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";

// Reemplazar las letras acentuadas por letras sin tilde
// para que strlen() cuente cada carácter como un byte.
$fraseSinAcentos = str_replace(
    ["á", "é", "í", "ó", "ú", "Á", "É", "Í", "Ó", "Ú", "ñ", "Ñ"],
    ["a", "e", "i", "o", "u", "A", "E", "I", "O", "U", "n", "N"],
    $frase
);

echo "Cantidad de caracteres: " . strlen($fraseSinAcentos);

?>

</body>
</html>
