<?php
//include_once 'encabezado.php';
session_start();
?>
<!-- // ***************************************************************************************
// * Nombre:visor_c.php
// * Funcionalidad:visualizar las compras al ser procesadas
// * creado: felix roman mendez zambrano // frmz/18/08/2023
// *
// **************************************************************************************** -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <!-- <link rel="ico" href="./img/dbweb.ico"> -->
    <title>Factura de Compra</title>
</head>

<body>
    <div class="div-90">
        <input type="button" value="  Ir a Compras  " class="btn--radius2" onclick="location.replace('./inventarios.php')">
        <input type="button" value="  Ir a Inicio  " class="btn--radius2" onclick="location.replace('./index.php')">
    </div>
    <iframe src="/Reportes/ReportesCompras.php" style="margin-left:30px;width:96%;height:640px;" frameborder="2"></iframe>

</body>

</html>