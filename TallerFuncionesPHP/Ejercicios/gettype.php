<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/styles.css">
    <title>Funcion Gettype</title>
</head>
<body>

<h1>Ejercicio 2</h1>
<h2>Enunciado:</h2>
<p>Inicializar las siguientes variables y con la ayuda de la función gettype() mostrar a que tipo de dato pertenecen. </p>

<?php 
$a = 5;
$b = "Hola";
$c = 5.7;
$d = true;


echo "$a = " . gettype($a) . "<br>";
echo "$b = " . gettype($b) . "<br>";
echo "$c = " . gettype($c) . "<br>";
echo "$d = " . gettype($d) . "<br>";

?>
</body>
</html>