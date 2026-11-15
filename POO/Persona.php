<?php

class Persona
{
    private int $edad = 28;
    public string $nombre;

    function mensajeEdad (int $edad) :string{
        if($edad < 18){
            return "Precio infantil";

        } else if ($edad < 30){
            return "Precio Joven";

        } else {
            return "Precio adulto";
        }
    }
    function cumplirAños(): void
    {
        $this->edad++;
    }

    function __construct(int $edad, string $nombre)
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    function __toString(): string
    {
        return $this->nombre . " (" . $this->edad . ")";
    }

    function __get(string $atributo)
    {
        if ($atributo == "nombre") {
            return "Anonimo";
        }
        if ($atributo == "edad") {
            return $this->edad - 2;
        }
    }

    function __set($name, $value)
    {
        if ($name == "edad" && $value < 100) {
            $this->edad = $value;
        }
    }
}

$pepe = new Persona(25, "Pepe Luis");
$pepe->cumplirAños();
$pepe->edad = 56;
echo $pepe->nombre . "\n";
echo $pepe->edad;
// this no esta definido
//$this->nombre="Manuel";

