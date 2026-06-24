<?php
session_start();
if (!isset($_SESSION['nombreusuario'])) {
    header('location:index.php');
}
?>
<!-- // ***************************************************************************************
// * Nombre:config_pagina.php
// * Funcionalidad:configurar las imresiones
// * creado: felix roman mendez zambrano // frmz/18/08/2023
// *
// **************************************************************************************** -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./img/dbweb.ico">
    <script src="./js/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="./css/styles.css">
    <script src="./js/functions.js"></script>
    <script>
        window.onload = function() {
            config_page('1')
        }
    </script>
    <title>Configuracion Impresiones</title>
</head>

<body>
    <script>
        $empresa = <?php echo $_SESSION['txt_rif_empresa']; ?>;
    </script>


    <div style="float: left;margin-top:10px; margin-left:10px;width: 40%; height: 630px; box-shadow: 5px 5px 5px 5px seagreen;">
        <!-- <iframe src="./reportes/ReportePersonal.php" style="width:99%;height:599px;" frameborder="2"></iframe> -->
        <!--<iframe src="./Reportes/FacturaElectro.php" style="width:99%;height:599px;" frameborder="2"></iframe>-->
        <iframe id="Reporte" src="./Reportes/tuto8.php" style="width:99%;height:599px;" frameborder="2"></iframe> 
    </div>
    <div style="text-align:center;float: left;margin-top:10px; margin-left:10px;width: 57%; height: 630px; box-shadow: 5px 5px 5px 5px seagreen;">

        <label class="label4">Para la configuración de la página, tener encuenta que las medida estan dadas en milímetros</label>
        <div class="div-50">
            <div style="background-color: black;">
                <label style="color:white">Configuración de Página</label>
            </div>
            <label>. Ancho... ..... Alto .... Nro Lineas . Margen Izq</label>
            <br>
            <input type="number" class="text-margin-10" id="ancho_p" placeholder="Ancho Página">
            <input type="number" class="text-margin-10" id="alto_p" placeholder="Alto Página">
            <input type="number" class="text-margin-10" id="nroline" placeholder="Lineas Página">
            <input type="number" class="text-margin-10" id="left_" placeholder="Margen Izq.">
            <br>
            <label>Margen Der..... Top..... .... USD ........... Bs....</label><br>
            <input type="number" class="text-margin-10" id="rigth_" placeholder="Margen Der.">
            <input type="number" class="text-margin-10" id="top" placeholder="Margen Top.">
            <input type="text" class="text-margin-10" id="Exp_moneda" placeholder="Moneda Extranjera">
            <input type="text" class="text-margin-10" id="Exp_monedaN" placeholder="Moneda Nacional">
            <div style="background-color: black;">
                <label style="color: white;">Ajustes Margen entre Paginas.</label><br>
            </div>
            <input type="number" class="text-margin-10" id="space_header" placeholder="Es/Página">

        </div>
        <div class="div-50">
            <div style="background-color: black;">
                <label style="color:white">Ajustes Ancho (Cant Descripcion precio subtotal)</label>
            </div>
            <label>Cantidad...Descripción.......Precio........Subtotal </label><br>
            <input type="number" class="text-margin-10" id="ancho_cant" placeholder="Ancho Cant">
            <input type="number" class="text-margin-10" id="ancho_desc" placeholder="Ancho Descrip">
            <input type="number" class="text-margin-10" id="ancho_precio" placeholder="Ancho Precio">
            <input type="number" class="text-margin-10" id="ancho_subtotal" placeholder="Ancho Subtotal">
            <label>Linea Tamaño Fuente Titulo Subtitulos Descrip</label><br>
            <input type="number" class="text-margin-10" id="space_subline" placeholder="Ancho caracter">
            <input type="number" class="text-margin-10" id="font_title" placeholder="Fuente título">
            <input type="number" class="text-margin-10" id="font_subtitle" placeholder="Fuente subtítulo">
            <input type="number" class="text-margin-10" id="font_desc" placeholder="FDescrip">
            <label>Linea Tamaño Fuente RIF / Nro Fact/Control</label><br>
            <input type="number" class="text-margin-10" id="font_rif" placeholder="Fuente RIF">
            <input type="number" class="text-margin-10" id="font_fact" placeholder="F/Fact/Control">

        </div>
        <div class="div-50" style="background-color: white;">
            <div style="background-color: black;">
                <label style="color: white;">Ajustes logo ancho alto, margen Top y Izq.</label><br>
            </div>
            <!-- <label></label><label style="color:white">.....</label> -->
            <input type="number" class="text-margin-10" id="logo_w" placeholder="Ancho logo">
            <input type="number" class="text-margin-10" id="logo_h" placeholder="Alto logo">
            <input type="number" class="text-margin-10" id="logo_l" placeholder="Top Logo">
            <input type="number" class="text-margin-10" id="logo_t" placeholder="Izq Logo">
            
            <input type="checkbox" id="sn_logo"><label> Ver Logo </label>
            <form action="./cnn/update_imagen.php" method="POST" enctype="multipart/form-data">
                <input type="file" class="text-margin" name="logo"  accept=".jpg ,.png" ><br>
                <input type="text" name="empresa" id="empresa" hidden>
                <input type="submit" class="btn--radius" value="Cargar logo de la Empresa"> 
                
            </form>
        </div>
        <div id="check" class="div-50">
            <div style="background-color: black;">
                <label style="color:white">Mostrar y/o Ocultar Datos de Impresión</label>
            </div>
            <input type="checkbox" name="" id="sn_factura"><label> Nro Factura </label>
            <input type="checkbox" name="" id="sn_control"><label> Nro Control </label>
            <input type="checkbox" name="" id="sn_cambia"><label> Inter Fact/Control</label><br>
            <input type="checkbox" name="" id="vernota"><label> Nota Al pie </label>
            <input type="checkbox" name="" id="verprovidencia"><label>Providencia </label>
            <input type="checkbox" name="" id="ck_titulo"><label>Título </label>
            <input type="checkbox" name="" id="ck_rif"><label>RIF</label><br>
            <input type="checkbox" name="" id="ck_dir"><label>Dirección </label>
            <input type="checkbox" name="" id="ck_doble"><label>Doble Página </label>
            <input type="checkbox" name="" id="ck_IGTF"><label>IGTF </label>
        </div>
        <br> <textarea class="text-margin" id="providencia" cols="100" rows="6" placeholder="Providencia Administrativa Seniat"></textarea>
        <textarea class="text-margin" id="notapie" cols="100" rows="8" placeholder="Nota al pie de condiciones de pago "></textarea>
        <input type="button" class="btn--radius" value="Cargar Datos de Impresión" id="cargaDatos" onclick="config_page();">
        <input type="button" class="btn--radius" value=" Guardar " onclick="Save_page();">
        <input type="button" class="btn--radius" value=" Refescar Página " onclick="location.reload();">
        <input type="button" class="btn--radius" value=" Página Inicio " onclick="location.replace('./index.php');">

    </div>
</body>

</html>