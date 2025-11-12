<?php

class Persona {

    public static $dia= '7 de septiembre';

    public static function saludo($nombre = null){
        if($nombre){
            return 'Hola, buen dia ' . $nombre;

        }else{
            return 'Hola, buen dia';
        }
        
    }
}

// $persona1 = new Persona;
// echo $persona1->saludo('NIOCO');

echo Persona::saludo('nioco');

?>