<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/styles.css">
    <title>Funcion isset</title>
</head>
<body>

<h1>Ejercicio 3</h1>
<h2>Enunciado:</h2>
<p>Mostrar el resultado de la función isset() teniendo como parámetro la variable $b.</p>

<?php 

$b = "Hola";

echo "$b = " . isset($b) . "<br>";

?>

<p>Esto devuelve true porque la variable $b está definida.</p>
<p>Recordemos que isset sirve para verificar si una variable está definida y no es null.</p>
</body>
</html>