
<?php
interface Personaje{
    public function getName(): string;
    public function getDescription(): string;
}

class Superman implements Personaje{
    public function getName(): string{
        return "Superman";
    }

    public function getDescription(): string{
        return "Superman no tiene armas, solo super poderes.";
    }
}

abstract class PersonajeDecorator implements Personaje {
    protected $personaje;

    public function __construct(Personaje $personaje) {
        $this->personaje = $personaje;
    }

    public function getName(): string {
        return $this->personaje->getName();
    }

    public function getDescription(): string {
        return $this->personaje->getDescription();
    }
}

class ArmaDeBatman extends PersonajeDecorator {
    public function getDescription(): string {
        return $this->personaje->getDescription() . " Además, tiene tranquilizadores y bombas adhesivas.";
    }
}

class MartilloDeThor extends PersonajeDecorator {
    public function getDescription(): string {
        return $this->personaje->getDescription() . " Además, tiene un martillo.";
    }
}

// Crea un personaje base
$superman = new Superman();
echo "Descripción: " . $superman->getDescription() . " | Nombre: " . $superman->getName() . PHP_EOL;

// Decorando a Superman con las armas de Batman (es un ejemplo, ¡no tiene sentido lógico!)
$supermanConArmasDeBatman = new ArmaDeBatman($superman);
echo "Descripción: " . $supermanConArmasDeBatman->getDescription() . " | Nombre: " . $supermanConArmasDeBatman->getName() . PHP_EOL;

//  decorando a ese mismo personaje con el martillo de Thor
$supermanConMartilloYArmasDeBatman = new MartilloDeThor($supermanConArmasDeBatman);
echo "Descripción: " . $supermanConMartilloYArmasDeBatman->getDescription() . " | Nombre: " . $supermanConMartilloYArmasDeBatman->getName() . PHP_EOL;