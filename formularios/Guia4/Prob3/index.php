<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Problema 3</title>
</head>
<body>
    <main class="container">
        <h1 align="center">Contrato</h1>
        <form action="process.php" method="post">
            <div class="campo">
                <label for="txtNombre"> Nombre completo (Empleado): </label>
                <textarea name="txtNombre" id="txtNombre" rows="1"></textarea>
                <label for="txtDomicilio">Domicilio: </label>
                <textarea name="txtDomicilio" id="txtDomicilio" rows="1"></textarea>
            </div>
            <input type="submit" value="Enviar">
        </form>
    </main>
</body>
</html>