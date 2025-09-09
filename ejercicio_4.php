<?php
interface EstrategiaSalida {
    public function mostrar($mensaje);
}

class SalidaConsola implements EstrategiaSalida {
    public function mostrar($mensaje) {
        echo "Consola: " . $mensaje . "\n";
    }
}

class SalidaJSON implements EstrategiaSalida {
    public function mostrar($mensaje) {
        echo json_encode(["mensaje" => $mensaje], JSON_PRETTY_PRINT) . "\n";
    }
}

class SalidaTXT implements EstrategiaSalida {
    public function mostrar($mensaje) {
        $archivo = "salida.txt";
        file_put_contents($archivo, $mensaje . PHP_EOL, FILE_APPEND);
        echo "Mensaje guardado en $archivo\n";
    }
}

class Mensaje {
    private $estrategia;

    public function __construct(EstrategiaSalida $estrategia) {
        $this->estrategia = $estrategia;
    }


    public function setEstrategia(EstrategiaSalida $estrategia) {
        $this->estrategia = $estrategia;
    }

    public function mostrar($mensaje) {
        $this->estrategia->mostrar($mensaje);
    }
}


$mensaje = new Mensaje(new SalidaConsola());
$mensaje->mostrar("Hola desde consola!");


$mensaje->setEstrategia(new SalidaJSON());
$mensaje->mostrar("Hola desde JSON!");


$mensaje->setEstrategia(new SalidaTXT());
$mensaje->mostrar("Hola desde archivo TXT!");
