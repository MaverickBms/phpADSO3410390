<?php
require_once 'Cuenta.php';
session_start();

if (!isset($_SESSION['cuentas'])) {
    $_SESSION['cuentas'] = array();
}
$mensaje = "";

// Crear una cuenta nueva.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $numero = trim($_POST['numero']);
    if ($numero !== "" && !isset($_SESSION['cuentas'][$numero])) {
        $_SESSION['cuentas'][$numero] = new Cuenta(
            $numero, trim($_POST['titular']), (float) $_POST['saldo'], $_POST['tipo']
        );
        $mensaje = "Cuenta creada correctamente.";
    } else {
        $mensaje = "El número de cuenta está vacío o ya existe.";
    }
}

// Ejecutar una operación sobre las cuentas.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['operar'])) {
    $origen = $_POST['origen'];
    $valor = (float) $_POST['valor'];

    if (isset($_SESSION['cuentas'][$origen])) {
        $cuenta = $_SESSION['cuentas'][$origen];
        $accion = $_POST['accion'];

        if ($accion === 'ingresar') {
            $mensaje = $cuenta->ingresarDinero($valor);
        } elseif ($accion === 'retirar') {
            $mensaje = $cuenta->retirarDinero($valor);
        } elseif ($accion === 'factura') {
            $mensaje = $cuenta->pagarFactura($valor);
        } elseif ($accion === 'transferir') {
            $destino = $_POST['destino'];
            if (isset($_SESSION['cuentas'][$destino]) && $destino !== $origen) {
                $mensaje = $cuenta->transferir($valor, $_SESSION['cuentas'][$destino]);
            } else {
                $mensaje = "Seleccione una cuenta de destino diferente y existente.";
            }
        }
    } else {
        $mensaje = "Seleccione una cuenta válida.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Administrar cuentas</title></head>
<body>
<h1>Administración de cuentas</h1>
<?php if ($mensaje !== "") echo "<p><b>" . htmlspecialchars($mensaje) . "</b></p>"; ?>

<h2>Crear cuenta</h2>
<form method="POST">
    <input type="hidden" name="crear" value="1">
    Número de cuenta: <input name="numero" required><br><br>
    Nombre del titular: <input name="titular" required><br><br>
    Saldo inicial: <input type="number" name="saldo" min="0" step="0.01" required><br><br>
    Tipo de cuenta:
    <select name="tipo">
        <option>Ahorros</option>
        <option>Corriente</option>
    </select><br><br>
    <button type="submit">Crear cuenta</button>
</form>

<h2>Realizar operación</h2>
<?php if (count($_SESSION['cuentas']) > 0) { ?>
<form method="POST">
    <input type="hidden" name="operar" value="1">
    Cuenta de origen:
    <select name="origen">
        <?php foreach ($_SESSION['cuentas'] as $numero => $cuenta) { ?>
            <option value="<?php echo htmlspecialchars($numero); ?>">
                <?php echo htmlspecialchars($cuenta->titular . " - " . $numero); ?>
            </option>
        <?php } ?>
    </select><br><br>
    Operación:
    <select name="accion">
        <option value="ingresar">Ingresar dinero</option>
        <option value="retirar">Retirar dinero</option>
        <option value="factura">Pagar factura</option>
        <option value="transferir">Transferir a otra cuenta</option>
    </select><br><br>
    Valor: <input type="number" name="valor" min="0.01" step="0.01" required><br><br>
    Cuenta de destino (solo para transferencias):
    <select name="destino">
        <option value="">Seleccione</option>
        <?php foreach ($_SESSION['cuentas'] as $numero => $cuenta) { ?>
            <option value="<?php echo htmlspecialchars($numero); ?>">
                <?php echo htmlspecialchars($cuenta->titular . " - " . $numero); ?>
            </option>
        <?php } ?>
    </select><br><br>
    <button type="submit">Realizar operación</button>
</form>
<?php } else { ?>
<p>Primero debe crear una cuenta.</p>
<?php } ?>

<h2>Cuentas registradas</h2>
<?php if (count($_SESSION['cuentas']) === 0) { ?>
    <p>Aún no hay cuentas.</p>
<?php } else { ?>
<table border="1" cellpadding="6">
<tr><th>Número</th><th>Titular</th><th>Tipo</th><th>Saldo</th></tr>
<?php foreach ($_SESSION['cuentas'] as $cuenta) { ?>
<tr>
    <td><?php echo htmlspecialchars($cuenta->numero); ?></td>
    <td><?php echo htmlspecialchars($cuenta->titular); ?></td>
    <td><?php echo htmlspecialchars($cuenta->tipo); ?></td>
    <td>$<?php echo number_format($cuenta->saldo, 2, ',', '.'); ?></td>
</tr>
<?php } ?>
</table>
<?php } ?>
<p><a href="reiniciar.php">Borrar todas las cuentas de esta sesión</a></p>
</body>
</html>
