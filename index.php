<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <title>Test</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <!-- Imagen principal: la carpeta `img` está en la raíz del proyecto, así que la ruta relativa desde index.php es "img/..." -->
        <img src="img/Panda.jpeg" alt="soy un lindo Panda" width="600" height="400"><br><br>

        <!-- Form con input tipo imagen que actúa como botón (lleva al menú) -->
        <form action="menuConexion.php" method="get">
            <input type="image" src="img/home.png" alt="home" width="60" height="40"><br>
        </form>

        <!-- Conservamos un enlace al menú si se necesita -->
        <div>Este es el contenido</div>
        <a href="http://localhost/Practica1/menuConexion.php">Visita el menú</a>
    </body>
</html>