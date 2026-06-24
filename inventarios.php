<?php
session_start();
if (!isset($_SESSION['nombreusuario'])) {
    header('location:index.php');
}
?>
<!-- // ***************************************************************************************
// * Nombre:inventaria.php
// * Funcionalidad:registro del proceso de compras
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
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script src="./js/functionsup.js" type="text/javascript"></script>
    <script src="./js/functioninven.js" type="text/javascript"></script>
    <!-- se modifico  -->
    <link rel="icon" href="./img/dbweb.ico">
    <title>Segunda</title>
</head>

<body>
    <script>
        $del = '0';
        $empresa = <?php echo $_SESSION['txt_rif_empresa']; ?>;
    </script>

    <div class="div-100">

        <!-- botes de facturas-->
        <input type="button" value="Actualiza Proveedor" class="btn--radius2" onclick="seekSupplier();">
        <input type="button" value="Nuevo/Actualiza Producto" class="btn--radius2" onclick="insert_product();">
        <input type="button" value="Inventarios" class="btn--radius2" onclick="insert_global();">
        <!--button type="button" class="btn--radius"><img src="./imagen/edit.png" width=8%> Inventario </button-->
        <input type="button" value="Fact Pendiente" class="btn--radius2" onclick="fact_pendiente();">
        <input type="button" value="Borrar Fact Pendiente" class="btn--radius2" onclick="">
        <input type="button" value="Categoria" class="btn--radius2" onclick="spuiCateg();">
        <input type="button" value="Imprimir Factura" class="btn--radius2" onclick="print_compra();">
        <input type="button" value="  Inicio  " class="btn--radius2" id="salir" onclick="location.replace('./index.php')">
        <?php
        if (isset($_SESSION['nombreusuario'])) {
            $usuario = $_SESSION['nombreusuario'];
            // echo "<form action='./cerrar.php' method:'post' style='float: left'>";
            // echo "<input type='submit'  class='btn--radius2' value='Cerrar Sesión'>";
            echo "<label style='color:white; margin-left:1rem;' >Usuario:</label><label id='users' style='color:white; margin-right:1rem;'>$usuario</label>";

            // echo "</form>";
        }
        ?>
    </div>

    <!-- DIV CORRESPONDIENTE A LOS DATOS DEL CLEINTE PARA FACTURAR-->
    <div name="suppli" id="suppli" class="div-25">
        <div style="background-color: black;">
            <label style="color:white;font-weight: bold;"><?php echo $_SESSION['txtname']; ?></label><br>
            <label style="color:white;font-weight: bold;"><?php echo $_SESSION['txt_rif_empresa']; ?></label>
            <br>
            <label for="" class="label3"> Datos del Proveedores </label><br>
        </div>
        <label class="label1" for=""> Nombres y Apellidos/Razon Social </label>
        <input type="text" class="text-margin" name="txt_name" style="font-size: 1.5rem;" id="txt_name" onblur="seek_call(this);">

        <select name="supplier" id="supplier" size=8 class="text-margin" onchange="chance_supplier(this);">

        </select>
        <label for="">RIF/CI/Pasaporte:</label>
        <input type=" text" class="text-margin-three" name="txt_rif" id="txt_rif" onblur="seek_supplier(this);">
        <br><label for="">Fecha Facturación</label>
        <input type="date" id="fecha" name="fecha" placeholder="ingrese la fecha de facturacion" class="text-margin" style=" color:red;font-size: 24px; font-weight: bold;" onkeypress="_enter(event,'txt_nro_fact');">
        <br>
        <label for="" id=" lnro_fact">Nro Factura</label>
        <input type="text" name="txt_nro_fact" id="txt_nro_fact" class="text-margin-three" onblur="ceros(this);" onkeypress="_enter(event,'txt_nro_control')">
        <br><label for="" id="lnro_control">Nro Control</label>
        <input type="text" name="txt_nro_control" id="txt_nro_control" class="text-margin-three" onblur="ceros(this);">
        <br>
        <input type="button" value="  Aceptar  " class="btn--radius" id="save" onclick="ValidaDatos('1');">
        <input type="button" value=" Proveedor Nuevo " class="btn--radius" id="new" onclick="insert_sup();"><br>
        <br>
    </div>

    <div class="div-25" id="winsupplier" hidden>
        <!-- apartir de aqui corresponde a declaracion de datos correspondientes de la facturacion,empresa,datos del cliente y los
        productos a facturar  -->
        <div style="background-color: black;">
            <input type="text" id="txt_name_empresa" class="label31" hidden>
            <input type="text" id="txt_rif_empresa" class="label3" hidden>
        </div>
        <div style="background-color: black;">
            <label style="color:white;font-weight: bold;"><?php echo $_SESSION['txtname']; ?></label><br>
            <label style="color:white;font-weight: bold;">RIF-<?php echo $_SESSION['txt_rif_empresa']; ?></label>
        </div>

        <!-- DATOS DEL CLIENTE-->
        <input type="text" name="cliente" id="cliente" class="text-margin" hidden>
        <input type="number" name="rif_cliente" id="rif_cliente" class="text-margin" hidden>

        <!--Datos de entrada de facturacion-->
        <label for="txt_desc">Ingrese Código/Barras o Descripción</label><br>
        <input type="text" id="txt_desc" onblur="seek();" class="text-margin" style="font-size: 1.3rem;"><br>


        <label for="imp_sub_total">Descripción</label>
        <!--se procede a realizar busqueda de productos bien sea descripcion parcial o completa, codigo y codigo de barras
        se muestra lainformacion en un select/option de seis lineas-->
        <!--<select name="desc" id="desc" class="text-margin" onchange="selectchange(this);" onblur="document.getElementById('categoria').style.display = 'none'" size=4>-->
        <select name="desc" id="desc" class="text-margin" onchange="selectchange_(this);" size=4>

        </select>
        <label for="cant_inv" style="font-weight: bold; color:red;">Exitencia</label>
        <!--DATOS PARA REGISTRO DE VENTA DE LOS PRODUCTOS======-->
        <input type="number" id="cant_inv" name="cant_inv" class="text-margin-three" class="text-margin-three" style="width: 25%;" disabled>
        <label for="cant">Cantidad</label>
        <!--DATOS PARA REGISTRO DE VENTA DE LOS PRODUCTOS======-->
        <input type="number" id="cant" name="cant" value="1" class="text-margin-three" style="width: 25%;">
        <!--final de datos de entrada de facturacion-->

        <label for="imp_precio">Precios Nuevo</label><label style="color:rgb(253, 245, 212)">..............</label><label for="imp_precio"> Actual</label> <br>
        <input type="number" id="imp_precioN" name="imp_precioN" class="text-margin-three" style="width: 35%; margin-right:2rem;">
        <input type="number" id="imp_precio" name="imp_precio" class="text-margin-three" style="width: 35%;">
        <!--<br>-->
        <input type="checkbox" id="chkUtil" class="text-margin-three" style="height: 1.3rem; width: 1.3rem;" onclick="CheckBox('chkUtil');" hidden>
        <label for="" hidden>Incluye iva al precio de venta..?</label>
        <br><label for="imp_precio">%Utilidad </label><label style="color:rgb(253, 245, 212)">.............</label><label>Precio Venta Detal </label> <br>
        <input type="number" id="pjeUtil" class="text-margin-three" onblur="pje_util();">
        <input type="number" id="imp_precio_venta" name="imp_precio_venta" class="text-margin-three" style="width: 35%; margin-right:2rem;">
        <br>

        <label for="codigo">Codigo</label>
        <input type="text" id="codigo" name="codigo" class="text-margin-three1" style="width:25%" disabled hidden>
        <input type="text" id="xcodigo" name="xcodigo" class="text-margin-three1" style="width:25%" disabled>
        <label for="">Barra</label>
        <input type="text" id="cod_bar" name="cod_bar" class="text-margin-three1" disabled>
        <br>
        <label style="font-weight: bold;" for="nro_fact">Nro Factura</label>
        <input type="number" name="nro_fact" id="nro_fact" size=8 class="text-margin-three" disabled>
        <input type="text" name="item" id="item" hidden>
        <br>
        
        <label style="font-weight: bold;">Importe Exento </label><label style="color:rgb(253, 245, 212)"> ..... ........</label><label style="font-weight: bold;"> Importe IVA </label>
        <br>
        <input type=" number" name="imp_exento" id="imp_exento" value="0" disabled class="text-margin-three" style="width: 35%; margin-right:2rem;">
        <input type="number" name="imp_impuesto" id="imp_impuesto" value="0" disabled class="text-margin-three"> <br>
        <label style="font-weight: bold;">Base Imponible</label> <label style="color:rgb(253, 245, 212)">... ........</label><label style=" font-weight: bold;">Importe Sub-Total</label> <br>
        <input type="number" name="sub_imp_total_iva" id="sub_imp_total_iva" value="0" disabled class="text-margin-three" style="width: 35%; margin-right:2rem;">


        <input type="number" name="sub_imp_total" id="sub_imp_total" value="0" disabled class="text-margin-three">
        <br> <label style="color:rgb(253, 245, 212)">. . . . . ..</label><label style="font-weight: bold;">Importe Total:</label>
        <input type="number" name="imp_total" id="imp_total" value="0" disabled class="text-margin-three">
        <br>

        <input type="text" name="pje_iva" id="pje_iva" hidden>
        <input type="button" class="btn--radius" value="Cargar Inventario" onclick="pfactura();">
        <!-- //modificado 26/10/2023 -->
        <input type="button" value="Imprimir Factura" class="btn--radius" onclick="print_compra();">
        <br><br>
        <!--input type="text" id="tt"-->
    </div>
    <div name="update_cant" id="update_cant" class="div-25" hidden>
        <!--br>
            <input type="text" id="descripcion" name="descripcion" class="text-margin" disabled-->
        <div style="background-color: black;">
            <label for="" id="ltxt_cant" class="label2">Descripción:</label>
        </div>
        <textarea id="txt_desc_c" class="text-margin" cols="39" rows="3" class="text-margin" disabled></textarea>
        <label for="">Importe Precio Compra</label><br>
        <input type="numeric" name="imp_precioNew" id="imp_precioNew" class="text-margin-three"><br>
        <label for="">Importe Precio Venta</label><br>
        <input type="numeric" name="imp_precioVen" id="imp_precioVen" class="text-margin-three"><br>
        <label for="" id="ltxt_cant">Modificar la Cantidad:</label><br>
        <input type="numeric" name="txt_cantidad" id="txt_cantidad" class="text-margin-three" onblur="updatecant();">
        <br>
    </div>
    <div id="insert_suppliers" class="div-25" hidden>
        <div style="background-color: black;">
            <label for="" class="label3"> Datos del Proveedores </label><br>
        </div>
        <!--label class="label1">Datos del Proveedor</label-->
        <input type="text" class="text-margin" id="txt_names" placeholder="Nombre o Razon Social">
        <label class="label1">Nro de Rif/Documento/Pasaporte</label>
        <select name="tipodoc" id="tipodoc" class="text-margin">
        </select>
        <br>
        <input type="number" class="text-margin" id="txt_rif_s" placeholder="Nro del Rif/Ce/Pasaporte" onblur="seek_doc();">

        <label class="label1">Domicio Fiscal</label>
        <textarea name="txt_dir_s" id="txt_dir_s" cols="40" rows="5"></textarea>
        <label class="label1">Nro de telf de contacto</label>
        <input type="number" class="text-margin" id="txt_cel_s" placeholder="Nro de telefónico">
        <label class="label1">email/correo electrónico</label>
        <input type="email" class="text-margin" id="txt_email" placeholder="email/Correo electrónico"/>
        <label class="label1">Persona de contacto</label>
        <input type="text" class="text-margin" id="txt_cont_s" placeholder="Persona de contacto">
        <label class="label1">cel de contacto</label>
        <input type="number" class="text-margin" id="txt_celp_s" placeholder="cel de contacto">
        <label class="label1">Fecha de Registro</label>
        <input type="date" class="text-margin" id="fec">
        <br>

        <input type="button" value="Buscar Datos" class="btn--radius" onclick="seekSupplier();">
        <input type="button" value="Guardar Proveedor" class="btn--radius" onclick="save_sup();">
        <input type="button" value="  Salir  " class="btn--radius" onclick="exit_();">

        <br><br>
    </div>
    <div id="categoria" class="div-25" hidden>
        <div style="background-color: black;">
            <label class="label3"> Categoria de Productos </label>
        </div>
        <input type="text" id="name_supplier" class="text-margin-three" style="text-align: center;font-size: 1.3rem; width: 95%;" disabled>
        <label class="label1" for=""> Descripción Presentación tipo I</label>
        <input type="text" id="txt_desc1" class="text-margin">
        <label class="label1" for=""> Precio Presentación I ...</label>
        <input type="number" id="imp_precio1" class="text-margin-three"><br>
        <label class="label1" for=""> Cantidad/Presentación I </label>
        <input type="number" id="cant1" class="text-margin-three">
        <br>
        <label class="label1" for=""> Descripción Presentación II </label>
        <input type="text" id="txt_desc2" class="text-margin">
        <label class="label1" for=""> Precio Presentación II ...</label>
        <input type="number" id="imp_precio2" class="text-margin-three"> <br>
        <label class="label1" for=""> Cantidad/Presentación II </label>
        <input type="number" id="cant2" class="text-margin-three">
        <br>
        <input type="button" value=" Guardar/Modificar " class="btn--radius" onclick="spiu_grabar();">
        <input type="button" value="   Salir.   " class="btn--radius" onclick="Salir();">
        <br>
    </div>
    <div id="new_product" class="div-40" style="border-bottom: 1rem solid black;" hidden>
        <div style="background-color: black;">
            <label class="label3" style="color: while;">Registro de Productos/Artículos Nuevos</label>
        </div>
        <br>
        <input type="text" id="txt_desc_producto" maxlength="50" class="text-margin-4" placeholder="DESCRIPCION DEL ARTICULO/PRODUCTO" onblur="seek_product();">
        <input type="text" id="txt_cod_barra" maxlength="20" class="text-margin-4" placeholder="Ingrese código de barra">
        <input type="text" id="txt_codigo" maxlength="9" class="text-margin-4" placeholder="Ingrese código personal">
        <br>
        <select name="select_product" id="select_product" class="text-margin-4" size=4 onchange="select_product(this);">

        </select>
        <br>
        <br>
        <select name="select_iva" id="select_iva" class="text-margin-4">

        </select>
        <br>
        <input type="button" value="  Salir  " class="btn--radius" onclick="Salir();">
        <input type="button" value="  Graba/Actualiza  " class="btn--radius" onclick="save_productos();">
        <br>
    </div>
    <div id="fact_pendiente" class="div-35" hidden>
        <label for="">Facturas Pendientes</label>
        <select id="fact_pend" name="fact_pend" class="text-margin" size=8 onblur="loadfact(this);">

        </select>
    </div>
    <!-- nuevo 26/10/2023 -->
    <div id="fpago" name="fpago" class="div-35" hidden>
        <div style="background-color: black;">
            <label style="color:white;">INVENTARIO REGISTRADO</label>
        </div>
        <label id="imppcambio" class="label4" style="font-size: 1.4rem;"></label><br>
        <label id="imppcambioP" class="label4" style="font-size: 1.4rem;"></label><br>
        <input type="checkbox" name="chk_efe" id="chk_efe" checked=true onclick="Checks(1);">
        <label class="label4"> Efectivo </label>
        <input type="checkbox" name="chk_deb" id="chk_deb" onclick="Checks(2);">
        <label class="label4"> Débito </label><br>
        <input type="checkbox" name="chk_cre" id="chk_cre" onclick="Checks(3);">
        <label class="label4"> Crédito </label>
        <input type="checkbox" name="chk_not" id="chk_not" onclick="Checks(4);">
        <label class="label4"> Nota Entrega </label>
        <br>
        <div style="width: 32%; float:left;">
            <label> Total Monto USD </label>
            <input type="text" id="imp_total_fact" class="text-margin">
            <br><label> Total Monto de IVA</label>
            <input type="text" id="imp_total_IVA" class="text-margin">
        </div>
        <div style="width: 32%;float:left;">
            <label> Total Monto Bs.</label>
            <input type="text" id="imp_total_factN" class="text-margin">
            <br><label> Total Monto de IVA</label>
            <input type="text" id="imp_total_IVAN" class="text-margin">
        </div>
        <div style="width: 32%;float:left;">
            <label> Total Monto $COP</label>
            <input type="text" id="imp_total_factP" class="text-margin">
            <br><label> Total Monto de IVA</label>
            <input type="text" id="imp_total_IVAP" class="text-margin">
        </div>
        <input type="text" id="chk" value="1" hidden>
        <input type="button" value=" Porcesar Compra " class="btn--radius" onclick="CargaInventarioCompra()">
        <input type="button" value="    Salir    " class="btn--radius" onclick="document.getElementById('fpago').style.display = 'none'">

    </div>
    <div name="items_product" id="items_product" class="div-70" hidden>
        <table>
            <thead>
                <tr>
                    <!--th>Items</th-->
                    <th>Código</th>
                    <!--<th>Bar</th>-->
                    <th>Cant</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>pje iva</th>
                    <th>Sub Total</th>
                     <th>Existencia</th>
                    <th>Inventario</th>
                    <th> Borrar../..Editar</th>
                </tr>
            </thead>
            <tbody id="tablita">
                <tr>

                </tr>
            </tbody>
        </table>
    </div>


</body>

</html>