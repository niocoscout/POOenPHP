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

    function mostrarInformacion(){
        return $this->nombre . ' tiene: ' . $this->edad . ' y es de: ' . $this->pais;
    }

}


$persona1 = new Persona('Nioco',29,'ARG');


class Estudiante extends Persona{
    
    function __construct($nombre,$edad,$pais,$carrera){
        parent::__construct($nombre,$edad,$pais);
        $this->carrera = $carrera;
    }
    function mostrarInformacion(){
        return $this->nombre . ' tiene: ' . $this->edad . ' y es de: ' . $this->pais . ' carrera: ' . $this->carrera;
    }
}

$persona2 = new Estudiante('Nioco',21,'ARG','desarrollador');
echo $persona2->mostrarInformacion();



?>