<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Problema 5</title>
</head>
<body>
    <main class="container">
        <h2>Problema 5</h2>
        <?php 
        $usuarios = ["Pepe" => "1234", "Juan" => "5678", "Luis" => "9012", "Ana" => "3456"];

        echo "El usuario Pepe tiene la contraseña: " . $usuarios["Pepe"];
        ?>
    </main>
</body>
</html>