<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de empleado</title>
</head>
<body>
    <h1>Registro de empleado</h1>
    <form action="procesardatos.php" method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Sueldo:</label><br>
        <input type="number" name="sueldo" min="0" step="0.01" required><br><br>

        <label>Correo electrónico:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Fecha de nacimiento:</label><br>
        <input type="date" name="fechaNacimiento" required><br><br>

        <label>Peso (kg):</label><br>
        <input type="number" name="peso" min="0" step="0.01" required><br><br>

        <label>Altura (metros):</label><br>
        <input type="number" name="altura" min="0" step="0.01" required><br><br>

        <button type="submit">Enviar datos</button>
    </form>
</body>
</html>
