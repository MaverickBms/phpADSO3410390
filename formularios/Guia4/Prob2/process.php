<?php 
// Verificar que el formulario se envió por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Recibir datos del formulario con valor por defecto
$nombre = $_POST['txtNombre'] ?? "";
$ingresos = $_POST['txtIngresos'] ?? "";

//Comprobamos si los ingresos superan los 3000 para cobrar impuestos.
if ($ingresos == "Mas de $3000") {
    $msg = "Debe pagar impuestos";
} else {
    $msg = "No debe pagar impuestos";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Problema 2 (Resultados)</title>
</head>
<body>
    <main class="container">
        <h2>Datos del usuario</h2>
        <div class="campo">
            <label>Nombre: <?php echo $nombre; ?></label>
        </div>
        <div class = "campo">
            <label>Resultado: <?php echo $msg; ?></label>
        </div>
        <a href="index.php" class="btn-volver">Volver</a>
    </main>
</body>
</html>
