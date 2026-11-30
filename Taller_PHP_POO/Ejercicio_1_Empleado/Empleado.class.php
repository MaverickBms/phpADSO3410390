<?php
class Empleado {
    public $nombre;
    public $sueldo;
    public $email;
    public $fechaNacimiento;
    public $peso;
    public $altura;

    // Guarda los datos recibidos del formulario.
    public function inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura) {
        $this->nombre = $nombre;
        $this->sueldo = $sueldo;
        $this->email = $email;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    // Este método privado revisa si el sueldo supera los $2.000.000.
    private function debePagarImpuestos($sueldo) {
        return $sueldo > 2000000;
    }

    // Muestra los datos y el resultado de la revisión de impuestos.
    public function imprimir() {
        echo "<h2>Información del empleado</h2>";
        echo "<p><b>Nombre:</b> " . htmlspecialchars($this->nombre) . "</p>";
        echo "<p><b>Sueldo:</b> $" . number_format($this->sueldo, 0, ',', '.') . "</p>";
        echo "<p><b>Correo:</b> " . htmlspecialchars($this->email) . "</p>";
        echo "<p><b>Fecha de nacimiento:</b> " . htmlspecialchars($this->fechaNacimiento) . "</p>";
        echo "<p><b>Peso:</b> " . htmlspecialchars($this->peso) . " kg</p>";
        echo "<p><b>Altura:</b> " . htmlspecialchars($this->altura) . " m</p>";

        if ($this->debePagarImpuestos($this->sueldo)) {
            echo "<p><b>Impuestos:</b> Sí debe pagar impuestos.</p>";
        } else {
            echo "<p><b>Impuestos:</b> No debe pagar impuestos.</p>";
        }
    }

    // Calcula la edad y muestra si puede votar (18 años o más).
    public function mostrarEdadYVotacion() {
        $nacimiento = new DateTime($this->fechaNacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($nacimiento)->y;

        echo "<p><b>Edad:</b> " . $edad . " años</p>";
        if ($edad >= 18) {
            echo "<p>Puede votar.</p>";
        } else {
            echo "<p>No puede votar todavía.</p>";
        }
    }
}
?>
