<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/styles.css">
    <title>Funcion unset</title>
</head>
<body>

<h1>Ejercicio 4</h1>
<h2>Enunciado:</h2>
<p>Aplicarle a la variable b la función unset(). Mostrar el resultado de la función isset() teniendo como parámetro la variable $b.</p>

<?php

$b = "Hola";

// Comprobar si la variable existe antes de eliminarla
echo "Antes de unset(): " . (isset($b) ? "true" : "false") . "<br>";

// Eliminar la variable
unset($b);

// Comprobar si la variable existe después de eliminarla
echo "Después de unset(): " . (isset($b) ? "true" : "false") . "<br>";

?>

</body>
</html>
