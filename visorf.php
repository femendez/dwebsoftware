<?php
//include_once 'encabezado.php';
session_start();
?>
<!-- // ***************************************************************************************
// * Nombre:visor.php
// * Funcionalidad:visualizar el pdf de impresion de ventas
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
    <link rel="ico" href="./img/dbweb.ico">
    <title>Facturación</title>
</head>

<body>
    <div class="div-90">
        <input type="button" value="  Ir a Ventas  " class="btn--radius2" onclick="location.replace('facturacion.php')">
        <input type="button" value="  Ir a Inicio  " class="btn--radius2" onclick="location.replace('index.php')">
    </div>
    <!-- <iframe src="./reportes/ReportePersonal.php" style="margin-left:30px;width:96%;height:640px;" frameborder="2"></iframe> -->
    <!--<iframe src="./Reportes/FacturaElectro.php" style="margin-left:30px;width:96%;height:640px;" frameborder="2"></iframe>-->
    <iframe src="./Reportes/tuto8.php" style="margin-left:30px;width:96%;height:640px;" frameborder="2"></iframe>

</body>

</html>