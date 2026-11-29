<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Problema 4 (Días Semana)</title>
</head>
<body>
    <main class="container">
    <?php 
    $diasSemana = ["Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado", "Domingo"];

    for ($i = 0; $i < count($diasSemana); $i++) {
        if ($i == 0 || $i == count($diasSemana) - 1) {
            echo "<p>[" . $i . "] " . $diasSemana[$i] . "</p>";
        }
    }
    ?>
    </main>
</body>
</html>