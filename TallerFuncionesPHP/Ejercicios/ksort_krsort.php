<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funciones ksort y krsort</title>
</head>
<body>
    <h1>Ejercicio 7</h1>
    <h2>Enunciado:</h2>
    <p>Crear el siguiente arreglo escalar en php. </p> 
    <p>Mostrar el resultado. Aplicarle al arreglo la función sort(), mostrar el resultado. Aplicarle al arreglo la función rsort(), mostrar el resultado.</p>
    <?php 

    $nombres = [48 => "Camisa", 75 => "Pantalon", 26 => "Chaqueta", 35 => "Gorra", 45 => "Camiseta", 22 => "Medias", 17 => "Correa", 15 => "Zapatos"];
    
    echo "Arreglo Original:";
    echo "<pre>";
    print_r($nombres);
    echo "</pre>";

    echo "<br>"; 
    echo "Arreglo Ordenado Ascendente (Según los IDs):";
    ksort($nombres);
    echo "<pre>";
    print_r($nombres);
    echo "</pre>";

    echo "<br>"; 
    echo "Arreglo Ordenado Descendente (Según los IDs):";
    krsort($nombres);
    echo "<pre>";
    print_r($nombres);
    echo "</pre>";
    ?>
</body>
</html>