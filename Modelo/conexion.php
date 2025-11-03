<?php

class conexion{
        public function conectar(){
            $servidor="localhost:3308"; //127.0.0.1
            $db="bddatos";
            $username="root";
            $pass="";
           echo "1";
           // $conexion = new PDO("mysql:host=$servidor;dbname=$db", $username, $pass);
            $conexion = mysqli_connect($servidor, $username, $pass);
            if (!$conexion) {
                  die("Conexión falló " . mysqli_connect_error());     
                  echo "2";
                 return "Conexión falló";
            }
           else { 
                echo "conexion exitosa";
                //return conexion;
            
            }
           
            
             mysqli_close($conexion);
        }
}

