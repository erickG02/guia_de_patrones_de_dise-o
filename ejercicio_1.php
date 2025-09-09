<?php

 interface Caracteristicas{
        public function getNombre(): string;
        public function getVelocidad(): int;
        public function ataque():string;
}

class Esqueleto implements Caracteristicas{
    private int $velocidad;

    public function __construct() {
        $this->velocidad = 10;
    }

    public function getNombre(): string{
        return "Esqueleto";
    }

    public function ataque(): string{
        $vida = 100;
        $numeroDeGolpesPorSegundo =5;
        $daño = 50;
        $dañoTotal = $numeroDeGolpesPorSegundo*$daño;
        
        return sprintf(
            "%s ataca rápidamente %d veces (daño %d total).",
            $this->getNombre(),
            $vida,
            $numeroDeGolpesPorSegundo,
            $dañoTotal,
        );
    }

    public function getVelocidad(): int{
        return $this->velocidad;
    }

}

class Zombie implements Caracteristicas{
    private int $velocidad;

    public function __construct(){
        $this->velocidad = 5;
    }

    public function getNombre(): string{
        return "Zombie";
    }
       public function ataque(): string{
        $vida = 200;
        $numeroDeGolpesPorSegundo =10;
        $daño = 350;
        $dañoTotal = $numeroDeGolpesPorSegundo*$daño;
        
        return sprintf(
            "%s ataca rápidamente %d veces (daño %d total).",
            $this->getNombre(),
            $vida,
            $numeroDeGolpesPorSegundo,
            $dañoTotal,
        );
    }

    public function getVelocidad(): int{
      return  $this->velocidad;
    }

}

class Factory{
 
    const NIVEL_FACIL = 'facil';
    const NIVEL_DIFICIL = 'dificil';

    public static function create(string $level):Caracteristicas{
   $level = mb_strtolower(trim($level));
        return match ($level) {
            self::NIVEL_FACIL => new Esqueleto(),
            self::NIVEL_DIFICIL => new Zombie(),
            default => throw new InvalidArgumentException("Nivel no soportado: {$level}"),
        };
    }

}

function prueba(string $nivel){
    echo "=== Nivel solicitado: $nivel ===\n";

    try{
        $personaje = Factory::create($nivel);
        echo "Se creo: " . $personaje->getNombre() . "\n";
        echo "Velocidad: ". $personaje->getVelocidad() . "\n";
        echo "Ataque: " . $personaje->ataque() . "\n";
    }catch(InvalidArgumentException $e){
         echo "Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

prueba('facil');
prueba('dificil');


