<?php

abstract class Persona{ //abstract es una funcion que solo se puede acceder a la clase desde una clase heredada.
    public function saludo(){
        return 'Hola';

    }
}

class Estudiante extends Persona{

}

$nioco1 = new Estudiante();
echo $nioco1->saludo();

?>