<?php
include 'Empleado.class.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Por favor, complete el formulario primero.";
    exit;
}

$empleado = new Empleado();
$empleado->inicializar(
    $_POST['nombre'],
    (float) $_POST['sueldo'],
    $_POST['email'],
    $_POST['fechaNacimiento'],
    (float) $_POST['peso'],
    (float) $_POST['altura']
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del empleado</title>
</head>
<body>
    <h1>Resultado</h1>
    <?php
    $empleado->imprimir();
    $empleado->mostrarEdadYVotacion();
    ?>
    <p><a href="index.php">Regresar</a></p>
</body>
</html>
