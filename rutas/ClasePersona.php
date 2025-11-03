<!DOCTYPE html>
<head>
    <title> Prueba de clases</title>
</head>
<body>
<p>

<?php

    declare(strict_types=1);

    class Persona
    {

        private $_nombre;
        private $_apPaterno
        private $_apMaterno
        private $_numero;

        /**
         * Default constructor
         */
        public function __construct($nombre,$apellidoPaterno,$apMaterno,$numero)
        {
            $_nombre=$nombre;
            $_apPaterno=$apellidoPaterno;
            $_apMaterno=$apPaterno;
            $_numero=$numero;
        }

        public function  hola()
        {
           return "hola yo soy el metodo hola, bienvenido"._nombre." "._apPaterno;
        }

        public function getInt valor1():
        {
            // TODO implement here
            return null;
        }

        /**
         * @param  $value
         */
        public function setInt valor1( $value)
        {
            // TODO implement here
        }
    }
    echo $persona1->hola();
    echo "<br>"

?>
</p>
</body>
</html>