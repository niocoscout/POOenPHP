<?php

    class Usuario{

        public $nombre;
        public $correo;

        function __construct($nombre, $correo){
            $this->nombre = $nombre;
            $this->correo = $correo;
        }

        public function mostrarNombre(){
            echo 'tu nombre es: ' . $this->nombre . '<br/>';
            return $this;
        }

        public function mostrarCorreo(){
            echo 'tu correo es: ' . $this->correo . '<br/>';
            return $this;
        }
    }

    $persona1 = new Usuario('nioco','correo@gmail.com');
    $persona1->mostrarNombre()->mostrarCorreo()
?>