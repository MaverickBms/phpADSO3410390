<?php
class Cuenta {
    public $numero;
    public $titular;
    public $saldo;
    public $tipo;

    public function __construct($numero, $titular, $saldo, $tipo) {
        $this->numero = $numero;
        $this->titular = $titular;
        $this->saldo = (float) $saldo;
        $this->tipo = $tipo;
    }

    public function ingresarDinero($valor) {
        if ($valor <= 0) return "El valor debe ser mayor que cero.";
        $this->saldo += $valor;
        return "Dinero ingresado correctamente.";
    }

    public function retirarDinero($valor) {
        if ($valor <= 0) return "El valor debe ser mayor que cero.";
        if ($valor > $this->saldo) return "No hay saldo suficiente.";
        $this->saldo -= $valor;
        return "Retiro realizado correctamente.";
    }

    public function pagarFactura($valor) {
        return $this->retirarDinero($valor);
    }

    public function transferir($valor, $cuentaDestino) {
        if ($valor <= 0) return "El valor debe ser mayor que cero.";
        if ($valor > $this->saldo) return "No hay saldo suficiente.";
        $this->saldo -= $valor;
        $cuentaDestino->saldo += $valor;
        return "Transferencia realizada correctamente.";
    }
}
?>
