<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion strpos</title>
</head>
<body>
    <h1>Ejercicio 17</h1>
    <h3>Enunciado:</h3>
    <p>Mostrar en que posición se encuentra la "@" en el email ingresado.</p>

    <h3>Solución:</h3>
    <?php 
    
    $correo = "7gYKc@example.com";
    echo $correo;
    echo "<br>";
    echo "La " . "@" . " se encuentra en la posicion " . strpos($correo, "@");
    ?>
</body>
</html>