<?php

class Vuelo {
    private string $cod_vuelo;
    private string $destino;
    private string $aerolinea;
    private int $clase;

    private float $precio_billete;
    private int $asiento_libres;

    public function __get(string $name){
        if (property_exists($this,$name)){
            return $this->$name;

        } else {
            return " Atributo ERROR";
        }
    }



    private function __construct(){

    }

    public function __clone(){
        trigger_error('La clonación no permitida', E_USER_ERROR);
    }

    function getsVuelos ($destino):array{
        
    }
}
