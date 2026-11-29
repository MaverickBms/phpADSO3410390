<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion strstr</title>
</head>
<body>
    <h1>Ejercicio 15</h1>
    <h2>Enunciado:</h2>
    <p>Mostrar solamente el nombre del correo sin @ ni dominio (Se puede utilizar la función de PHP: strstr)</p>

    <h2>Solución:</h2>
    <?php 

    $correo = "bernalmontesjuanjose6@gmail.com";
    echo strstr($correo, "@", true);
    ?>
</body>
</html>