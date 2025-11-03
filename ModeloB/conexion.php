<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$servidor="localhost:3308"; //127.0.0.1
$db="bddatos";
$username="root";
$pass="ad";
            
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