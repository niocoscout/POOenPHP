<?php

class Persona{
    public $nombre;
    public $edad;
    public $pais;
    
    function __construct($nombre,$edad,$pais){
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->pais = $pais;
    }

    public function mostrarInformacion(){
        echo $this->nombre . ' tiene: ' . $this->edad . ' y es de: ' . $this->pais . '<br/>';
    }
}


$persona1 = new Persona('Nioco',29,'ARG');
// $persona1->nombre= 'Nioco';
// $persona1->edad = 29;
// $persona1->pais = 'ARG';

$persona1->mostrarInformacion();

 $persona2 = new Persona('BRayan',39,'ARG');
// $persona2->nombre= 'Nioco2';
// $persona2->edad = 29;
// $persona2->pais = 'ARG';



$persona2->mostrarInformacion();
?> 