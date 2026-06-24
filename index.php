<?php
    session_start();
    if(isset($_SESSION['txt_rif_empresa']) && isset($_SESSION['sn_fast_Fodd']) && $_SESSION['sn_fast_food']==1){
        // $url = 'location.replace("./Delivery/index_delivery.php")';
        // echo "<input type='button' class='btn--radius2' value='Pedidos Online' onclick ='" . $url . "'>";
        header('location:./Delivery/index_delivery.php');
    }
?>
<!-- // ***************************************************************************************
// * Nombre:Index.php
// * Funcionalidad:pagina principal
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
    <script src="https://unpkg.com/read-excel-file@5.x/bundle/read-excel-file.min.js"> </script>
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script src="./js/functioni.js"></script>
     <link rel="icon" type='imagen/png' href="./css/dbweb1.png">  
    <title>dbWebSoftware</title>
</head>

<body>
    <script>
    
        $empresa = <?php if(isset($_SESSION['txt_rif_empresa'])){echo $_SESSION['txt_rif_empresa'];}else{echo 0;} ?>
    </script>
    <div class="div-100">

        <!--input type="button" class="btn--radius2" value="Entrar Session" onclick="location.replace('./entrar.php')" onblur="document.getElementById('upload').style.display='none' ;document.getElementById('download').style.display='none'"-->
        <!-- <input type="button" class="btn--radius2" value="Iniciar Sesión" onclick="location.replace('./entrar.php')"> -->
        
        <input type="button" class="btn--radius2" value="Registro de Inventarios" onclick="location.replace('./inventarios.php')">
        <input type="button" class="btn--radius2" value="Facturación" onclick="location.replace('./facturacion.php')">
        <input type="button" class="btn--radius2" value="Subir Plantillas Excel" onclick="CerrarSalir();location.replace('./abrirExcel.php')">
        <input type="button" class="btn--radius2" value="Bajar Plantillas Excel" onclick="CerrarSalir();submenus('2');">
        <input type="button" class="btn--radius2" value="Reportes" onclick="CerrarSalir();submenus('3');">
        <input type="button" class="btn--radius2" Value="Utilidades" name="utils" id="utils" onclick="CerrarSalir();submenus('4');">
        <input type="button" class="btn--radius2" value="Reportes Fiscales" onclick="CerrarSalir();document.getElementById('reporFiscal').style.display='block'">
        <!--<input type="button" class="btn--radius2" value="Prueba" onclick="location.replace('./prueba.php');">-->
        <label for="" style="color:white;"><?php
                                             if(isset($_SESSION['fastfood'])){
                                                if($_SESSION['fastfood']!=0){
                                                    $url = 'location.replace("./Delivery/index_delivery.php")';
                                                    echo "<input type='button' class='btn--radius2' value='Pedidos Online' onclick ='" . $url . "'>";
                                                }
                                            }
                                            if (isset($_SESSION['txt_rif_empresa'])) {
                                                $url = 'location.replace("./cerrar.php")';
                                                echo "<input type='button' class='btn--radius2' value='Cerrar sesión' onclick ='" . $url . "'>";
                                                echo $_SESSION['nombreusuario'];
                                            } else {
                                                $url = 'location.replace("./entrar.php")';
                                                echo "<input type='button' class='btn--radius2' value='Iniciar sesión' onclick ='" . $url . "'>";
                                            }
                                           
                                            ?></label>
        <label id='emp' hidden><?php if (isset($_SESSION['txt_rif_empresa'])) {
            echo $_SESSION['txt_rif_empresa'];}
                                            ?></label>
    </div>
    <div hidden id="pdown" class="11">
    </div>
    <div id="upload" class="div-11" style="margin-left:21%;" hidden>
        <div class="div-90">
            
            <input type="button" class="btn--radius_2" value="Plantilla de Clientes" onclick="upload_file('1');">
            <input type="button" class="btn--radius_2" value="Plantilla de Proveedor" onclick="upload_file('2');">
            <input type="button" class="btn--radius_2" value="Plantilla de Inventarios" onclick="upload_file('3');">
            <!--<input type="button" class="btn--radius_2" value="Plantilla de Clientes" onclick="DownloadFile('clientes.xlsx');">-->
            <!--<input type="button" class="btn--radius_2" value="Plantilla de Proveedor" onclick="DownloadFile('proveedores.xlsx');">-->
            <!--<input type="button" class="btn--radius_2" value="Plantilla de Inventarios" onclick="DownloadFile('inventarios.xlsx');">-->
            <!--<a href="./donwload/Inventarios.xlsx" id='inventarios' download="Plantilla_Inventarios.xlsx" >Descargar archivo</a>-->
        </div>
    </div>

    <div id="download" style="margin-left:33%; width:19%;" hidden>
        <div class="div-90">
            <br>
            <a class="btn--radius2" href="./download/proveedores.xlsx" download="p_proveedor"> Plantilla Proveedores.......</a>
            <br><br>
            <a class="btn--radius2" href="./download/clientes.xlsx" download="p_clientes"> Plantilla Clientes...............</a>
            <br><br>
            <a class="btn--radius2" href="./download/Inventarios.xlsx" download="p_inventarios"> Plantilla Inventarios........... </a>
            <br><br>

        </div>
    </div>

    <div id="reporte" class="div-15" style="margin-left:45%;" hidden>
        <div class="div-90">
            <input type="button" class="btn--radius_2" value="Ventas Diarias" onclick="reporteVentas();">
            <input type="button" class="btn--radius_2" value="Listado Compras" onclick="ReportCompras();">
            <input type="button" class="btn--radius_2" value="Inventarios.." onclick="ListadoInventarios();">
            <!--<input type="button" class="btn--radius_2" value="Inventarios menores" onclick="location.replace('#')">-->
            <!--<input type="button" class="btn--radius_2" value="Utilidades" onclick="location.replace('#')">-->

        </div>
    </div>
    <br>
    <div style="width: 22%;" id="files" hidden>
        <div class="div-90" style="text-align:center;">
            <label class="label2" style="color:white;text-align:center;font-style: italic;" id="c" hidden>Subir Archivos de Clientes</label>
            <input type="file" id="p_cliente" class="files" accept=".xls" onblur="location.replace('../excel/cargaexcel.php');" required hidden />
            <!--input type="file" id="p_cliente" class="files" accept=".xls" onblur="validarchivo('1')" required hidden /-->
            <label class="label2" style="color:white;text-align:center;font-style: italic;" id="p" hidden>Subir Archivos de Proveedor</label>
            <input type="file" id="p_proveedor" class="files" accept=".xls" onblur="validarchivo('2')" required hidden />
            <label class=" label2" style="color:white;text-align:center; font-style: italic;" id="i" hidden>Subir Archivos de Inventarios</label>
            <input type="file" id="p_inventario" class="files" accept=".xls" onblur="validarchivo('3')" required hidden />
            <input type="button" class="btn--radius" value="Carga de Archivo">
            <br>
        </div>
    </div>
    <!-- modificacion 26-10-2023 -->
    <div id="util" style="width: 17%;margin-left:51%" hidden>
        <div class="div-90">
            <input type="button" class="btn--radius_2" value=" Tipo de Cambio" onclick="submenus('6');">
            <input type="button" class="btn--radius_2" value=" Ajuste Formato Impresión " onclick="location.replace('./config_pagina.php');">
            <input type="button" class="btn--radius_2" value=" Politicas Privacidad " onclick="location.replace('./politicas_de_privacidad.php');">
            <input type="button" class="btn--radius_2" value=" Cambiar contraseña.." onclick="document.getElementById('chanpass').style.display='block';">
            <input type="button" class="btn--radius_2" value=" Acerca de.." onclick="acercades();">

        </div>
    </div>
    <div id="acercade" name="acercade" class="div-30" style="margin-left:5px; text-align: left; margin-left:30%; background-color:white;" hidden>
        <textarea name="" id="" cols="42" rows="7" style="background-color: white;font-size: 1rem;color:blue; font-style:italic;" disabled>

        dbwebsoftware.com
        Diseño y Desarrollo: Félix Méndez
        email: fmendez@dbwebsoftware.com
        version: 2.01b 08/2023
        copyright© 2023 Venezuela dbwebsoftware, Inc. all rights reserved  
        </textarea>
    </div>
    <!-- Modificacion de hoy  25-10-2023-->
    <div id="tipocambio" name="tipocambio" class="div-20" style="margin-left: 40%;margin-top:40px;background-color:white;" hidden>
        <div style="background-color: black;">
            <label style="color:white;font-weight: bold;font-size: 1.2rem;">Registro Tipo de Cambio</label>
        </div>
        <br>
        <form action="./cnn/execquery.php" method="post">
            <select name="moneda" id="moneda" class="text-margin" style=" color:red;font-size: 18px; font-weight: bold;">
                <?php include './cnn/conn.php';
                $sql = 'select * from ttipo_moneda';
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {

                ?>">
                <option value="<?php echo $row['txt_desc_corta']; ?>"><?php echo $row['txt_desc']; ?></option>
            <?php }
                mysqli_close($conn); ?>
            </select>
            <br>
            <input type="date" id="fec_reg" name="fec_reg" placeholder="ingrese la fecha de facturacion" class="text-margin" style=" color:red;font-size: 24px; font-weight: bold;" require />
            <br>
            <input type="text" name="imp_cambio" id="imp_cambio" placeholder="Tasa de cambio al dia" class="text-margin" style=" color:red;font-size: 24px; font-weight: bold;" require />
            <br>
            <!-- <input type="button" class="btn--radius" value="Salir" onclick="xSalir();"> -->
            <input type="submit" class="btn--radius" value="Registrar">
            <input type="button" class="btn--radius" value="  Salir  " onclick="document.getElementById('tipocambio').style.display='none'">
        </form>
    </div>
    
     <div class="div-20" style="margin-left: 35%;margin-top:40px;background-color:white;" id="chanpass" hidden> 
        <div style="background-color: black;">
            <label class="label1" style="font-style: italic; color:white">Cambio de Credenciales</label>
        </div>
        <form action="./cnn/conexion.php" method="post" id="post">
            <label style="font-size: 0.8rem;">Nueva Contraseña/Password</label>
            <input type="text" name="passn" id="passn" class="text-margin" placeholder="pass" required />
            <label style="font-size: 0.8rem;">Ingrese de Nuevo Contraseña/Password</label>
            <input type="text" name="passv" id="passv" class="text-margin" placeholder="pass" required />
            <br>
            <input type="submit" class="btn--radius" value="  Entrar  ">
            <input type="button" class="btn--radius" value="  Salir  " onclick="CerrarSalir();">
            <br><br>
        </form>
    </div>
    
    <div class="div-20" style="margin-left: 35%;margin-top:40px; background-color:white;" id="reporVentas" hidden>
        <div style="background-color: black;">
            <label class="label1" style="font-style: italic; color:white">Ingresar Rango de Fechas para reportes de Ventas</label>
        </div>
        <form action="./Reportes/reporVentas.php" method="post">
            <label style="font-size: 0.8rem;">Fecha de Inicio</label>
            <input type="date" name="fec_inicio" id="fec_inicio" class="text-margin" placeholder="pass" required />
            <label style="font-size: 0.8rem;">Fecha Final</label>
            <input type="date" name="fec_final" id="fec_final" class="text-margin" placeholder="pass" required />
            <input type="text" name="txtempresa" id="txtempresa" class="text-margin" hidden>
            <br>
            <input type="submit" class="btn--radius" value="  Entrar  ">
            <input type="button" class="btn--radius" value="  Salir  " onclick="document.getElementById('reporVentas').style.display='none'">
            <br><br>
        </form>
    </div>
    
    <div class="div-30" style="margin-left: 35%;margin-top:40px; background-color:white;" id="Inventarios" hidden >
        <div style="background-color: black;">
            <label class="label1" style="font-style: italic; color:white">Ingresar rango fechas para Listar las Compras realizadas</label>
        </div>
        <form action="./Reportes/ListadoVentas.php" method="post">
            <label style="font-size: 0.8rem;">Fecha de Inicio</label>
            <input type="date" name="fec_inicios" id="fec_inicios" class="text-margin" placeholder="fecha incial" required />
            <label style="font-size: 0.8rem;">Fecha Final</label>
            <input type="date" name="fec_finals" id="fec_finals" class="text-margin" placeholder="fecha final" required />
            <label style="font-size: 0.8rem;">Cantidades Mayores o iguales </label>
            <input type="number" name="cant" id="cant" class="text-margin" placeholder="Cantidades mayores a" required />
            <label style="font-size: 0.8rem;">Ordenar por </label>
            <select name="orden" id="orden" class="text-margin" style=" color:red;font-size: 18px; font-weight: bold;">
                <option value="1"> Ordenar Cantidad de menor a mayor </option>
                <option value="2"> Ordenar Cantidad de mayor a menor </option>
                <option value="3"> Descripción </option>
            </select>
             <label style="font-size: 0.8rem;"> Cantidad de Productos a Listar si es cero(0) Lista Todo </label>
            <input type="number" name="cantP" id="cantP" class="text-margin" placeholder="Cantidades mayores a" value='0' required />
            <input type="text" name="txt_empresas" id="txt_empresas" class="text-margin" hidden>
            <br>

            <input type="submit" class="btn--radius" value="  Entrar  ">
            <input type="button" class="btn--radius" value="  Salir  " onclick="document.getElementById('Inventarios').style.display='none'">
            <br><br>
        </form>
    </div>
    
    <div class="div-30" style="margin-left: 35%;margin-top:40px; background-color:white;" id="ReportCompras" hidden >
        <div style="background-color: black;">
            <label class="label1" style="font-style: italic; color:white">Ingresar rango fechas para Listar Compras</label>
        </div>
        <form action="./Reportes/Listado_Compras.php" method="post">
            <label style="font-size: 0.8rem;">Fecha de Inicio</label>
            <input type="date" name="fec_inicioc" id="fec_inicioc" class="text-margin" placeholder="fecha incial" required />
            <label style="font-size: 0.8rem;">Fecha Final</label>
            <input type="date" name="fec_finalc" id="fec_finalc" class="text-margin" placeholder="fecha final" onblur="ListaSupplier();" required />
            <label style="font-size: 0.8rem;">Cantidades Menores o iguales / si es cero lista todo el Inventario</label>
            <input type="number" name="cantc" id="cantc" class="text-margin" placeholder="Cantidades mayores a" required />
            <label style="font-size: 0.8rem;">Ordenar por </label>
            <select name="ordenc" id="ordenc" class="text-margin" style=" color:red;font-size: 18px; font-weight: bold;">
                <option value="1"> Ordenar Cantidad de menor a mayor </option>
                <option value="2"> Ordenar Cantidad de mayor a menor </option>
                <option value="3"> Descripción (a..z)</option>
                <option value="4"> Descripción (z..a)</option>
            </select>
            <label style="font-size: 0.8rem;">Tipo de Reporte </label>
            <select name="tiporeporte" id="tiporeporte" class="text-margin" style=" color:red;font-size: 18px; font-weight: bold;">
                <option value="1"> Compras detalladas por fecha </option>
                <option value="2"> Compras detalladas por Nro Factura </option>
                <option value="3"> Compras detalladas por Fecha y Proveedor</option>
                <option value="4"> Compras por Fecha</option>
                <option value="5"> Compras por Fecha y Nro Factura</option>
                <option value="6"> Compras por Fecha, Nro Factura y Proveedor</option>
            </select>
            <label style="font-size: 0.8rem;"> Sin seleccionar el proveedor se listan todas las compras a la fecha </label>
            <select name="rifC" id="rifC" class="text-margin" style=" color:red;font-size: 18px; font-weight: bold;">
            </select>
            
             <label style="font-size: 0.8rem;"> Cantidad de Productos a Listar si es cero(0) Lista Todo </label>
            <input type="number" name="cantcm" id="cantc" class="text-margin" placeholder="Cantidades mayores a" value='0' required />
            <input type="text" name="txt_empresaC" id="txt_empresaC" class="text-margin" hidden>
            <br>

            <input type="submit" class="btn--radius" value="  Entrar  ">
            <input type="button" class="btn--radius" value="  Salir  " onclick="document.getElementById('ReportCompras').style.display='none'"> 
            <br><br>
        </form>
    </div>
    
    <div class="div-20" style="margin-left: 35%;margin-top:40px; background-color:white;" id="reporFiscal" hidden>
        <div style="background-color: black;">
            <label class="label1" style="font-style: italic; color:white">Reportes Fiscales</label>
        </div>
            <br>
            <label style="font-size: 1.1rem;">Reporte X</label>
            <input type="checkbox" name="reporteX" id="reporteX" style="width:3rem;" required /><br>
            <label style="font-size: 1.1rem;">Reporte Z</label>
            <input type="checkbox" name="reporteZ" id="reporteZ" style="width:3rem" required />
            <br>
            <label style="font-size: 1.1rem;">Ip LocalL</label>
            <input type="checkbox" name="ip_local" id="ip_local" style="width:3rem" required />
            <input type="text" name="ip" id="ip" hidden/>
            <br>
            <input type="submit" class="btn--radius" value=" Imprimir Reportes Fiscales " onclick="ReportesXZ();">
            <input type="button" class="btn--radius" value="  Salir  " onclick="CerrarSalir();document.getElementById('reporFiscal').style.display='none'">
        <br><br>
    </div>
    
    
    
</body>

</html>


<script>
function CerrarSalir(){
    document.getElementById('chanpass').style.display='none'
    document.getElementById('reporFiscal').style.display='none'
    document.getElementById('ReportCompras').style.display='none'
    document.getElementById('Inventarios').style.display='none'
    document.getElementById('ReportCompras').style.display='none'
    document.getElementById('reporVentas').style.display='none'
    document.getElementById('download').style.display='none'
    document.getElementById('reporte').style.display='none'
}

function ReportesXZ(){
    if (document.getElementById('reporteX').checked){
        alert('reporteX')
        
    }
    if (document.getElementById('reporteZ').checked){
        alert('reporteZ')
    }
    if (document.getElementById('ip_local').checked){
        getLocalIP()
    }
}

function ReporteZ(){
    
}

function ReporteX(){
    
}

function getLocalIP() {
// 200.84.198.148
let iplocal=''

const IPLocal = '200.84.198.148'
let userIP = null
        const getIP = async () => {

            return await fetch('https://api.ipify.org?format=json')
            .then(response => response.json())
        }

        const getInfo = async (ip) => {

            /*
                https://ipstack.com/
                https://ipwhois.io/
                https://ipapi.co/
            */

            return await fetch('https://ipwhois.app/json/' + ip + '?lang=es')
            .then(response => response.json());
            
        }

        
        getIP().then(response => {
            
            document.getElementById('ip').value = response.ip
            // getInfo(userIP).then(location => {

            //     if(location){
            //         // alert(userIP+' '+location.city+' '+location.country+' '+location.country_capital+' '+location.country_code+' '+location.country_phone+' '+location.region)
            //         // document.querySelector('#ip').innerHTML = userIP;
            //         // document.querySelector('#city p span').innerHTML = location.city ?? 'error';
            //         // document.querySelector('#continent p span').innerHTML = location.continent ?? 'error';
            //         // document.querySelector('#country p span').innerHTML = location.country ?? 'error';
            //         // document.querySelector('#country_capital p span').innerHTML = location.country_capital ?? 'error';
            //         // document.querySelector('#country_code p span').innerHTML = location.country_code ?? 'error';
            //         // document.querySelector('#country_phone p span').innerHTML = location.country_phone ?? 'error';
            //         // document.querySelector('#currency p span').innerHTML = location.currency ?? 'error';
            //         // document.querySelector('#currency_rates p span').innerHTML = location.currency_rates ?? 'error';
            //         // document.querySelector('#isp p span').innerHTML = location.isp ?? 'error';
            //         // document.querySelector('#latitude p span').innerHTML = location.latitude ?? 'error';
            //         // document.querySelector('#longitude p span').innerHTML = location.longitude ?? 'error';
            //         // document.querySelector('#region p span').innerHTML = location.region ?? 'error';
            //         // document.querySelector('#timezone p span').innerHTML = location.timezone ?? 'error';
            //     }
            // })

        })
    const IpIndex=document.getElementById('ip').value
    const empresa=document.getElementById('emp').innerHTML


    const sql = "select * from tip_impresion where txt_rif_empresa = '"+empresa+"' and ip_local='"+IpIndex+"'"
    // alert(sql)
    IpL=false
    $.ajax({
        method: 'post',
        url:'./cnn/global_all.php',
        data: {
            'sql': sql
        },
        async: false,
        dataType: 'json',
        success: function (data) {
            if (data.length > 0) {
                // alert('entro')
                IpL=true
            }
        }
    })
    // alert(IpL)
     if(IpL){
            location.replace('http://localhost:8000/prueba/index.php')
       }
}</script>
