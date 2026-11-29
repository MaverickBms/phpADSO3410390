<?php 

// Verificar que el formulario se envió por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Recibir datos del formulario con valor por defecto
$user = $_REQUEST['user'] ?? "";
$pass = $_REQUEST['pass'] ?? "";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema 6 (Procesado)</title>
</head>
<body>
    <main classs = "conteiner">
        <h2>Problema 6</h2>
        <div class = "form">
            <p>Usuario: <?php echo $user;?></p>
            <p>Contraseña: <?php echo $pass;?></p>
            <p><?php echo $pass === $_REQUEST['pass'] ? "Las claves son iguales" : "Las claves no son iguales";?></p>
            <a href="index.php" class="btn-volver">Volver</a>
        </div>
    </main>
</body>
</html>