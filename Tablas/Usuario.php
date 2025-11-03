<?php

/* Creación de la clase Usuario */
class Usuario{


    private $db;
    private $usuario=array();

    public function __constructor()
    {
        require_once('conexion.php');
        $this->db=Conexion::conectar();
        $this->usuario=array();

    }
    
    public function validarUsuario($nombre, $clave){
        
        $this->nombre=filter_var($nombre,FILTER_SANITIZE_STRING);
        $this->clave=filter_var($clave,FILTER_SANITIZE_STRING);
        $stmt=$this->db->prepare('SELECT * FROM usuario WHERE usunombre=? AND usupassword=?');
        $stmt->bind_param('ss', $this->nombre,$this->clave);
        $stmt->execute();
        
        
        return $stmt;
        $stmt->close();
        $this->conexion->close();
    }


}

?>