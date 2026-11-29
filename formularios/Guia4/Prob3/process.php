<?php 
// Verificar que el formulario se envió por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Recibir datos del formulario con valor por defecto
$nombre = $_REQUEST['txtNombre'] ?? "";
$domicilio = $_REQUEST['txtDomicilio'] ?? "";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Problema 3 (Resultado Contrato)</title>
</head>
<body>
    <main class="container">
        <h2 align="center">Contrato</h2>
        <p>En la ciudad de <strong>Manizales Caldas</strong>, se acuerda entre la <strong> Empresa ADSO S.A.S </strong> representada por el <strong>Sr. Julian Humberto Salazar Pineda</strong> en su carácter de <u>Apoderado</u>, con <u>domicilio</u> en <strong> Kilómetro 10 vía al Magdalena, sector Maltería </strong>, y el <strong>Sr. <?php echo $nombre;?></strong>, futuro <u>Empleado</u> con <u>domicilio</u> en <strong><?php echo $domicilio;?></strong>, celebrar el presente  contrato a Plazo Fijo, de acuerdo a la normativa vigente de los artículos 90,92,93,94, 95 y concordantes de la Ley de Contrato de Trabajo N° 20.744. </p>
        <a href="index.php" class="btn-volver">Volver</a>
    </main>
</body>
</html>
