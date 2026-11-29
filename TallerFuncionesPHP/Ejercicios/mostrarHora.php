<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/styles.css">
    <title>Fecha y hora</title>
</head>
<body>

<h1>Ejercicio 1</h1>
<h2>Enunciado:</h2>
<p>Mostrar la fecha y hora del sistema en diferentes formatos.</p>

<?php

// Definir zona horaria
date_default_timezone_set('America/Bogota');

// Mostrar fecha en formato día-mes-año
echo date("d-m-y");
echo "<br>";

// Mostrar fecha con el día y el mes escritos de forma abreviada
echo date("D-M-Y");
echo "<br>";

// Mostrar fecha y hora en formato de 24 horas
echo date("d/m/y H:i:s");
echo "<br>";

// Mostrar fecha y hora en formato de 12 horas
echo date("d/m/y h:i:s A");

?>

</body>
</html>
