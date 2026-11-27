<?php
class Degree {
    private int $id;
    private string $name;
    private string $description;

    public function __construct(){
        $this->id = 0;
        $this->name = "";
        $this->description = "";
    }

    public function getID(): int{
        return $this->id;
    }

    public function setID(int $value): void{
        $this->id = $value; // Corregido el '='
    }

    public function getName(): string{ // Cambiado a string
        return $this->name;
    }

    public function setName(string $value): void{ // Cambiado a string
        $this->name = $value;
    }

    public function getDescription(): string{ // Agregado getter de description
        return $this->description;
    }

    public function setDescription(string $value): void{ // Agregado setter de description
        $this->description = $value;
    }
}