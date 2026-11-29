<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funciones sort y rsort</title>
</head>
<body>
    <h1>Ejercicio 6</h1>
    <h2>Enunciado:</h2>
    <p>Crear el siguiente arreglo escalar en php. </p> 
    <p>Mostrar el resultado. Aplicarle al arreglo la función sort(), mostrar el resultado. Aplicarle al arreglo la función rsort(), mostrar el resultado.</p>
    <?php 

    $nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];
    
    echo "Arreglo Original:";
    echo "<pre>";
    print_r($nombres);
    echo "</pre>";

    echo "<br>"; 
    echo "Arreglo Ordenado Ascendente (Según el Alfabeto):";
    sort($nombres);
    echo "<pre>";
    print_r($nombres);
    echo "</pre>";

    echo "<br>"; 
    echo "Arreglo Ordenado Descendente (Según el alfabeto):";
    rsort($nombres);
    echo "<pre>";
    print_r($nombres);
    echo "</pre>";
    ?>
</body>
</html>