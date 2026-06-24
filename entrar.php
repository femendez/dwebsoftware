<?php
session_start();
if (isset($_SESSION['nombreusuario'])) {
    header('location:index.php');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
     <link rel="icon" href="./img/dbweb.ico"> 
    <title>Entrar</title>
</head>

<body>
    <br><br>
    <div class="div-20" style="margin-left: 35%;">
        <div style="background-color: black;">
            <label class="label1" style="font-style: italic; color:white">Inicio de Sesión</label>
        </div>
        <form action="./cnn/conexion.php" method="post">
            <label style="font-size: 0.8rem;">Usuario/Login</label>
            <input type="text" name="name" id="name" class="text-margin" placeholder="login" required />
            <label style="font-size: 0.8rem;">Contraseña/Password</label>
            <input type="password" name="pass" id="pass" class="text-margin" placeholder="pass" required />
            <br>
            <input type="submit" class="btn--radius" value="  Entrar  ">
            <input type="submit" class="btn--radius" value="  Salir  " onclick="location.replace('index.php')">
            <br><br>
        </form>
    </div>
    
</body>

</html>