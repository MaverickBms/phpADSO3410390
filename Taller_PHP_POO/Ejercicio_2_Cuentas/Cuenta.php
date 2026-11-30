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
        if ($valor > 0) {
            $this->saldo += $valor;
            return "Dinero ingresado correctamente.";
        }
        return "Ingrese un valor mayor que cero.";
    }

    public function retirarDinero($valor) {
        if ($valor <= 0) {
            return "Ingrese un valor mayor que cero.";
        }
        if ($valor > $this->saldo) {
            return "No hay saldo suficiente.";
        }
        $this->saldo -= $valor;
        return "Retiro realizado correctamente.";
    }

    public function pagarFactura($valor) {
        // Para este ejercicio, pagar una factura descuenta el valor del saldo.
        return $this->retirarDinero($valor);
    }

    public function transferir($valor, $cuentaDestino) {
        if ($valor <= 0) {
            return "Ingrese un valor mayor que cero.";
        }
        if ($valor > $this->saldo) {
            return "No hay saldo suficiente para transferir.";
        }
        $this->saldo -= $valor;
        $cuentaDestino->saldo += $valor;
        return "Transferencia realizada correctamente.";
    }
}
?>
