<?php
session_start();
require_once 'Cuenta.php';

// El arreglo de cuentas se guarda en la sesión del usuario.
if (!isset($_SESSION['cuentas'])) {
    $_SESSION['cuentas'] = array();
}
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $numero = trim($_POST['numero']);
    if ($numero !== "" && !isset($_SESSION['cuentas'][$numero])) {
        $_SESSION['cuentas'][$numero] = new Cuenta(
            $numero, trim($_POST['titular']), (float) $_POST['saldo'], $_POST['tipo']
        );
        $mensaje = "Cuenta guardada en la sesión correctamente.";
    } else {
        $mensaje = "El número está vacío o ya existe.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['operar'])) {
    $origen = $_POST['origen'];
    $valor = (float) $_POST['valor'];

    if (isset($_SESSION['cuentas'][$origen])) {
        $cuenta = $_SESSION['cuentas'][$origen];
        if ($_POST['accion'] === 'ingresar') {
            $mensaje = $cuenta->ingresarDinero($valor);
        } elseif ($_POST['accion'] === 'retirar') {
            $mensaje = $cuenta->retirarDinero($valor);
        } elseif ($_POST['accion'] === 'factura') {
            $mensaje = $cuenta->pagarFactura($valor);
        } elseif ($_POST['accion'] === 'transferir') {
            $destino = $_POST['destino'];
            if (isset($_SESSION['cuentas'][$destino]) && $destino !== $origen) {
                $mensaje = $cuenta->transferir($valor, $_SESSION['cuentas'][$destino]);
            } else {
                $mensaje = "La cuenta de destino no es válida.";
            }
        }
    } else {
        $mensaje = "Seleccione una cuenta válida.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Cuentas con sesiones</title></head>
<body>
<h1>Cuentas bancarias usando sesiones</h1>
<?php if ($mensaje !== "") echo "<p><b>" . htmlspecialchars($mensaje) . "</b></p>"; ?>

<h2>Crear una cuenta</h2>
<form method="POST">
    <input type="hidden" name="crear" value="1">
    Número de cuenta: <input name="numero" required><br><br>
    Nombre del titular: <input name="titular" required><br><br>
    Saldo inicial: <input type="number" name="saldo" min="0" step="0.01" required><br><br>
    Tipo:
    <select name="tipo"><option>Ahorros</option><option>Corriente</option></select><br><br>
    <button type="submit">Guardar cuenta</button>
</form>

<h2>Operaciones</h2>
<?php if (count($_SESSION['cuentas']) > 0) { ?>
<form method="POST">
    <input type="hidden" name="operar" value="1">
    Cuenta:
    <select name="origen">
        <?php foreach ($_SESSION['cuentas'] as $numero => $cuenta) { ?>
        <option value="<?php echo htmlspecialchars($numero); ?>">
            <?php echo htmlspecialchars($cuenta->titular . " - " . $numero); ?>
        </option>
        <?php } ?>
    </select><br><br>
    Acción:
    <select name="accion">
        <option value="ingresar">Ingresar dinero</option>
        <option value="retirar">Retirar dinero</option>
        <option value="factura">Pagar factura</option>
        <option value="transferir">Transferir dinero</option>
    </select><br><br>
    Valor: <input type="number" name="valor" min="0.01" step="0.01" required><br><br>
    Cuenta destino (para transferir):
    <select name="destino">
        <option value="">Seleccione</option>
        <?php foreach ($_SESSION['cuentas'] as $numero => $cuenta) { ?>
        <option value="<?php echo htmlspecialchars($numero); ?>">
            <?php echo htmlspecialchars($cuenta->titular . " - " . $numero); ?>
        </option>
        <?php } ?>
    </select><br><br>
    <button type="submit">Ejecutar</button>
</form>
<?php } else { ?>
<p>Primero cree una cuenta para habilitar las operaciones.</p>
<?php } ?>

<h2>Listado de cuentas y saldos actuales</h2>
<?php if (count($_SESSION['cuentas']) === 0) { ?>
<p>No hay cuentas registradas.</p>
<?php } else { ?>
<table border="1" cellpadding="6">
<tr><th>Número</th><th>Titular</th><th>Tipo</th><th>Saldo actual</th></tr>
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

<p>Las cuentas y sus saldos permanecen guardados en la sesión mientras esta siga activa.</p>
<p><a href="reiniciar.php">Eliminar las cuentas de la sesión</a></p>
</body>
</html>
