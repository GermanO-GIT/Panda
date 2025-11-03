<!DOCTYPE html>
<head>
    <title> Test</title>	
</head>
<body>
  <h1>Ejemplo Conexión Base de Datos</h1>
  <form action="ModeloB/conexion.php" method="POST">           
            <input type ="submit" value= "Conectar">
  </form> <br>
  <form action="Modelo/close.php" method="POST">
            <input type ="submit" value= "Desconectar">
  </form> <br>
  <form action="Modelo/consulta.php" method="POST">
             <input type ="submit" value= "Consultar">
  </form> <br>
</body>
</html>