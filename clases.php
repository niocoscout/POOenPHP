<?php

class Persona{
    public $nombre;
    public $edad;
    public $pais;

    public function mostrarInformacion(){
        echo 'Hola mundo';
    }
}

$persona1 = new Persona;

// $persona1->mostrarInformacion();

$persona1->nombre = 'Nioco';
$persona1->edad = '29';
$persona1->pais = 'ARG';

echo $persona1->nombre . 'y tiene: ' . $persona1->edad;

?>