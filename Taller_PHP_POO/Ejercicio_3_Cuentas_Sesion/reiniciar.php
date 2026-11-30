<?php
session_start();
unset($_SESSION['cuentas']);
header('Location: index.php');
exit;
?>
