<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Problemas Guia 4</title>
</head>
<body>
    <main class="container">
        <form id="form1" action="process.php" method="post">
            <h2> Problema 2 </h2>
            <div class="campo">
                <label for="txtNombre">Nombre</label>
                <input type="text" name="txtNombre" id="txtNombre">
            </div>
            <label>¿Cuales son sus ingresos mensuales?</label>
            <div class ="radio-group">
                <input type="radio" name="txtIngresos" value="Menos de $1000" class="custom-radio">
                <span>Menos de $1.000</span>
            </div>
            <div class="radio-group">
                <input type="radio" name="txtIngresos" value="$1000 a $3000" class="custom-radio">
                <span>$1.000 a menos de $3.000</span>
            </div>
            <div class="radio-group">
                <input type="radio" name="txtIngresos" value="Mas de $3000" class="custom-radio">
                <span>Más de $3.000</span>
            </div>
            <button type="submit">Enviar</button>   
        </form>
    </main>
</body>
</html>