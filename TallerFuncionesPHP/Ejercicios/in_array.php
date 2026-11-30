<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion in_array</title>
</head>
<body>
    <h1>Ejercicio 20</h1>
    <h3>Enunciado:</h3>
    <p>Definir un vector de nombres y decir si el nombre de la persona ingresado ya existe.</p>

    <h3>Solución:</h3>
    <?php 

    $nombres = array("Pajarito", "Lechita", "Teo", "JuanDi", "Alejo");

    echo "<pre>";
    print_r ($nombres);
    echo "</pre>";
    
    $nombreIngresado = "JuanDi";
    
    echo "<br>";
    echo "El nombre ingresado es " . $nombreIngresado . ".";
    echo "<br>";

    if (in_array($nombreIngresado, $nombres)) {
        echo "El nombre " . $nombreIngresado . " ya existe.";
    } else {
        echo "El nombre " . $nombreIngresado . " no existe.";
    }

    ?>
</body>
</html>