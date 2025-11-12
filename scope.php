<?php
//public
//Pueden ser accedidos desde cualquier parte, ya sea dentro o fuera de nuestra clase.

//Protected
//Pueden ser accedidos desde dentro de la clase y otras clases que heredaron. Pero no fuera de estas.

//Private
//Solo pueden ser accedidos desde dentro de la clase en la que fueron creados.
//es decir que no podemos acceder a ellos desde otra clase que heredo y tampoco podemos acceder desde fuera de las clases.


class Usuario{

    public $nombre;
    public $correo;

    function __construct ($nombre,$correo){
        $this->nombre = $nombre;
        $this->correo = $correo;

    }

    function mostrarInfo(){
        return $this->correo;
    }
}

class Miembro extends Usuario{

    public function mostrarCorreo(){    
        return 'El correo es: ' . $this->correo;
    }
    
}

$usuario1 = new Miembro('carlos', 'correo@gmail.com');

echo $usuario1->mostrarCorreo();
