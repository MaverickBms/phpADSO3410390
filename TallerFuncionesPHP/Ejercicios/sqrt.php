<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion sqrt</title>
</head>
<body>
    <h1>Ejercicio 18</h1>
    <h3>Enunciado:</h3>
    <p>Mostrar la raiz cuadrada del peso (Utilizar función sqrt).</p>

    <h3>Solución:</h3>
    <?php 

    $peso = 63;
    echo sqrt($peso);

    // Mostrando solo 2 decimas
    echo "<br>";
    echo number_format(sqrt($peso), 2);

    ?>
</body>
</html>