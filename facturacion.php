<?php
session_start();
if (!isset($_SESSION['nombreusuario'])) {
    header('location:index.php');
}
//echo "<script>alert(" . $_SESSION['txt_rif_empresa'] . ")</script>"
?>
<!-- // ***************************************************************************************
// * Nombre:Facturacion.php
// * Funcionalidad:pagina facturacion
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
     <script src="./js/functions.js" type="text/javascript"></script>
    <link rel="shortcut icon" href="./img/dbweb.ico">
     <script>
        window.onload = function() {
            // alert()
            document.getElementById('txt_rif_cliente').focus()
            document.getElementById('winsale').style.display='none'
        }
    </script>
    <title>Facturación</title>
</head>

<body>
    <script>
        $del = '0';
        $empresa = <?php echo $_SESSION['txt_rif_empresa']; ?>;
    </script>

    <div>
        <div class="div-100">
            <input type="button" id="facturar" value=" Facturar " class="btn--radius2" onclick="check('1');Banco();Facturar();">
            <input type="button" value=" Nuevo Cliente " class="btn--radius2" onclick="Recarga();document.getElementById('txt_rif_empresa').focus();">
            <input type="button" value=" Factura Pendiente " class="btn--radius2" onclick="factura_pendiente();">
            <input type="button" value=" Borrar Factura Pendiente " class="btn--radius2" onclick="fact_delete();">
            <input type="button" value=" Ver Factura " class="btn--radius2" onclick="print_Fact(1,0);">
            <input type="button" value=" Reversar Factura " class="btn--radius2" onclick="fact_reverso();">
            <!--<input type="button" value=" Factura Electrónica " class="btn--radius2" onclick="print_Fact(3);">-->
            <input type="button" value=" Inicio " class="btn--radius2" onclick="location.replace('./index.php')">
            
            <!-- <input type="button" value="Utilidades" class="btn--radius2" onclick="print_Fact('2');"> -->
            <?php
            if (isset($_SESSION['nombreusuario'])) {
                $usuario = $_SESSION['nombreusuario'];
                //echo "<form action='./cerrar.php' method:'post' style='float: left' style='text-align: right;'>";
                //  echo "<input type='submit'  class='btn--radius2' value='Cerrar Sesión'>";
                echo "<label style='color:white; margin-right:1rem;' > Usuario: </lable><lable id='users' style='text-align: right;color:white; margin-right:1rem;'> $usuario</label>";
                //echo "</form>";
            }
            ?>
        </div>
        
        <!-- DIV CORRESPONDIENTE A LOS DATOS DEL CLEINTE PARA FACTURAR-->
        <div name="client" id="client" class="div-35" style="background-color:  rgb(255, 255, 250);">
            <br>
            <select name="cod_doc" id="cod_doc" class="text-margin">
                <?php include './cnn/conn.php';
                $sql = 'select * from ttipo_doc';
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {

                ?>">
                <option value="<?php echo $row['cod_doc']; ?>"><?php echo $row['txt_desc']; ?></option>
            <?php }
                mysqli_close($conn); ?>
            </select>

            <label for="">RIF/CI/Pasaporte:</label>
            <!--<input type="number" class="text-margin-three" name="txt_rif_cliente" id="txt_rif_cliente" title="ingrese el numero de documento y presion la Tecla ENTER" onkeypress="seek_call(this,'1');" placeholder="Nro Rif/CI/CE/Pasaporte" required />-->
             <input type="number" title="ingrese el numero de documento y presion la Tecla ENTER"  onkeypress="dEnter(event,'1')" class="text-margin-three" name="txt_rif_cliente" id="txt_rif_cliente"  placeholder="Nro Rif/CI/CE/Pasaporte" required />
            <br>
            <label for="">Nombres y Apellidos/Razon Social:</label>
            <input type="text" class="text-margin" title="ingrese el nombre y presiona la tecla tab"  name="txt_name_client" id="txt_name_client" onblur="seek_client();" 
            onkeypress="dEnter(event,'3')" placeholder="Nombre o Razón Social" required />
            <br> <label for="" id="ltxt_dir">Dirección:</label>
            <input type="text" title="ingrese el domicilio y presiona la tecla tab" name="txt_dir" id="txt_dir" class="text-margin" onkeypress="dEnter(event,'4')" placeholder="Dirección/Domicilio" required />
            <label for="" id="ltxt_cel">Celular/Telefono:</label>
            <input type="text" title="ingrese el nro de cel/telf y presiona la tecla tab" name="txt_cel" id="txt_cel" class="text-margin" onkeypress="dEnter(event,'5')" placeholder="Nro de Celular o Teléfono" required />
            <label for="" id="ltxt_cel">Correo Electrónico:</label>
             <input type="email" title="ingrese el email indispensable para factura electronica y presiona la tecla tab" name="txt_email" id="txt_email" onkeypress="dEnter(event,'6')" class="text-margin" placeholder="Coreo electronico" required />
            <br>
            <input type="button" value="  Actualizar/Insertar Datos  " id="aceptarc" class="btn--radius" onclick="insert_Client();">
            <input type="button" value=" Buscar RIF/CI " class="btn--radius" onclick="UpdateCliente();"><br>
            <br>
            <br>
        </div>
        
        <div class="div-25" id="winsale" hidden>
            <!-- apartir de aqui corresponde a declaracion de datos correspondientes de la facturacion,empresa,datos del cliente y los
        productos a facturar  -->
            <div style="background-color: black;">
                <label style="color:white;font-weight: bold;"><?php echo $_SESSION['txtname']; ?></label> <br>
                <label style="color:white;font-weight: bold;">RIF-</label>
                <label id="txt_empresa" style="color:white;font-weight: bold;"><?php echo $_SESSION['txt_rif_empresa']; ?></label>
                <input type="text" id="txt_rif_empresa" class="text-margin" hidden>
            </div>

            <!-- DATOS DEL CLIENTE-->
            <input type="text" name="cliente" id="cliente" class="text-margin" disabled>
            <input type="text" name="rif_cliente" id="rif_cliente" class="text-margin" disabled>
            <br>
            <!--Datos de entrada de facturacion-->
            <label for="txt_desc">Ingrese Código/Barras o Descripción</label><br>
            <input type="text" id="txt_desc" onblur="seek(this);" class="text-margin" onkeypress="dEnter(event,'2')" required /><br>
            <label for="imp_sub_total">Descripción</label><br>
            <!--se procede a realizar busqueda de productos bien sea descripcion parcial o completa, codigo y codigo de barras
        se muestra lainformacion en un select/option de seis lineas-->
            <select name="desc" id="desc" class="text-margin" onchange="selectchange(this);" size=8>

            </select><br>

            <label for="cant">Cant</label>
            <!--DATOS PARA REGISTRO DE VENTA DE LOS PRODUCTOS======-->
            <input type="number" id="cant" name="cant" onblur="call_product();" value="1" class="text-margin-one">
            <!--final de datos de entrada de facturacion-->
            <label for="imp_precio">Precio/Unidad</label>
            <input type="number" id="imp_precio" name="imp_precio" class="text-margin-one" style="width: 30%;" disabled>
            <br><label for="codigo">Código</label>
            <input type="text" id="codigo" name="codigo" class="text-margin-one" style="width:23%" disabled>
            <label for="codigo">Cod_Bar</label>
            <input type="text" id="cod_bar" name="cod_bar" class="text-margin-one" style="width: 32%;" disabled>
            <br>
            <label style="color:red;">Existencia</label>
            <input type="number" name="cant_inve" id="cant_inve" size=8 class="text-margin-one" style="color:red;" value="0" disabled>
            <label for="nro_fact" style="color:red;">Nro Factura</label>
            <input type="text" name="nro_fact" id="nro_fact" size=8 class="text-margin-one" style="color:red;" disabled>

            <!-- botes de facturas-->


            <input type="text" name="item" id="item" hidden>
            <input type="text" name="pje_iva" id="pje_iva" hidden>
            <input type="text" name="x" id="x" class="text-margin" hidden>
            <input type="text" id="ck_" class="text-margin" value='1' hidden>

            <br>
            <!--label class="three">Importe Sub Total</label>
            <input type="number" name="imp_sub_total" id="imp_sub_total" value="0" disabled class="text-margin-three">
            <br-->
            <label style="font-weight: bold;">Importe Exento...</label>
            <input type="number" name="imp_exento" id="imp_exento" value="0" disabled class="text-margin-three">
            <br>
            <label style="font-weight: bold;">Importe IVA.........</label>
            <input type="number" name="imp_impuesto" id="imp_impuesto" value="0" disabled class="text-margin-three">
            <br><label style="font-weight: bold;">Base Imponible...</label>
            <input type="number" name="sub_imp_total_iva" id="sub_imp_total_iva" value="0" disabled class="text-margin-three">
            <br>
            <label style="font-weight: bold;">Importe Sub-Total</label>
            <input type="number" name="sub_imp_total" id="sub_imp_total" value="0" disabled class="text-margin-three">
            <br><label style="font-weight: bold;">Importe Total.......</label>
            <input type="number" name="imp_total" id="imp_total" value="0" disabled class="text-margin-three">
            <br><br>

        </div>
        

        <div name="update_cant" id="update_cant" class="div-25" hidden>
            <!--br>
            <input type="text" id="descripcion" name="descripcion" class="text-margin" disabled-->
            <br>
            <label for="" id="ltxt_cant">Modificar la Cantidad:</label>
            <textarea name="txt_descrip" id="txt_descrip" class="text-margib" cols="40" rows="3"></textarea>
            <input type="number" name="txt_cantidad" id="txt_cantidad" class="text-margin-three" onblur="updatecant(this);" required />
            <br>
        </div>
        <input type="text" name="items" id="items" hidden>
        
        <div id="fact_pendiente" name="fact_pendiente" class="div-35" hidden>
            <div style="background-color: black; width:100%;">
                <label id="tipofact" class="label2" style="color:white;">Facturas Pendientes/Eliminar/Reverso</label>
            </div>
            <select id="fact_pend" name="fact_pend" class="text-margin" size=8 onblur="loadfact(this);">

            </select>
        </div>
        <!-- modificaciones 26-10-2023 -->
        <div style="background-color: white;" class="div-40" id="cierre" hidden>
            <div style="background-color: black; width:100%;">
                <label class="label2">fomar de pago</label> <br>
            </div>
            <input type="checkbox" name="efectivo" id="efectivo" onclick="check('1');">
            <label class="label1"> Divisa </label>
            <input type="checkbox" name="debito" id="debito" onclick="check('2');">
            <label class="label1"> Débito </label>
            <input type="checkbox" name="credito" id="credito" onclick="check('3');">
            <label class="label1"> Credito </label><br>
            <input type="checkbox" name="Nentrega" id="Nentrega" onclick="check('4');"> 
            <label class="label1"> Nota Entrega </label>
            <input type="checkbox" name="transferencia" id="transferencia" onclick="check('5');">
            <label class=" label1"> Transferencia </label>
            <br><label id="usd" class="label2"></label>
            <label id="cpeso" class="label2"></label>
            <!--<br><label id="peso" class="label2"></label>-->
            <!--<br><label id="bs" class="label2"></label>-->
            <br>
            <label class=" label31">TOTAL A PAGAR</la   bel><br>
            <label class="label31" id="limp_total"> </label>
            <input class="label31" id="imp_monto" type="number" onblur="vueltos();">
            <!--<br>-->
            <!--<input  id="spui" type="text">-->
            <!--<br>-->
            <label class="label31" id="limp_cambio"> Cambio/Vueltos </label>
            <input class="label31" id="imp_cambio" type="number" style="color:red;background-color: rgb(167, 167, 167);" disabled />
             <br>
            <label id="lid_pago" style="font-size:1rem;" hidden></label>
            <input id="cod_banco" hidden>
            <input class="text-margin" style="width:50%;margin-left:25%;" id="id_pago" type="text" hidden> 
            <label class="label2" id="imp_bs" style="font-size: 2rem;"></label>
            <label class="label2" id="imp_cop" style="font-size: 2rem;"></label>
            <br>
            <input type="button" class="btn--radius" value=" Imprime Ticket " onclick="box_close();salir_Cierre(1)">
            <!--<input type="button" class="btn--radius" value=" Imprime Ticket " onclick="Insert_this_Ventas();">-->
            <input type="button" class="btn--radius" value=" Enviar Ticket email " onclick="box_close(); print_Fact(3);salir_Cierre(1)">
            <input type="button" class="btn--radius" value=" Salir... " onclick="salir_Cierre(0);">
            <br><br>

        </div>
        <div style="background-color: white;" class="div-40" id="BancoPago" hidden>
            <div style="background-color: black; width:100%;">
                <br>
                <label class="label2"> Selecciona Banco </label> <br>
            </div>
            <select name="Bancodesc" id="Bancodesc" class="text-margin" size=26 onchange="selectBanco();">
            </select><br>
        </div>    
        <div style="background-color: white;" class="div-30" id="TarjetaPago" hidden>
            <div style="background-color: black; width:100%;">
                <br>
                <label class="label2"> Selecciona Tarjeta Credito </label> <br>
            </div>
            <select name="Tarjetadesc" id="Tarjetadesc" class="text-margin" size=5 onchange="selectTarjeta();">
            </select><br>
        </div>    
        <!-- DIV QUE MUESTRA LOS PRODUCTOS A SER FACTURADOS TRABAJO CON TABLAS NO DEVIERA PERO SE HIZO ASI-->
        <div name="items_product" id="items_product" class="div-70">
            <table>
                <thead>
                    <tr>
                        <!--th>Items</th-->
                        <th>Codigo</th>
                        <th>Barra</th>
                        <th>Cant</th>
                        <th>Descripcion</th>
                        <th>Precio Unidad</th>
                        <th>pje iva</th>
                        <th>Sub Total</th>
                        <th>..Borrar.....Editar....</th>
                    </tr>
                </thead>
                <tbody id="tablita">

                </tbody>
            </table>
        </div>
    </div>
    <input type="text" name="dat" id="dat" hidden>
    <input type="text" name="cod_tarjeta" id="cod_tarjeta" value="0" hidden>

</body>

</html>
<script>
function salir_Cierre(obj){
    // alert(obj)
    if(obj==1){
        document.getElementById('winsale').style.display='none'
        document.getElementById('items_product').style.display='none'
    }if(obj==0){
        document.getElementById('winsale').style.display='block'
        document.getElementById('items_product').style.display='block'
    }
    check('1')
    document.getElementById('TarjetaPago').style.display='none'
    document.getElementById('imp_monto').value=''
    document.getElementById("lid_pago").innerHTML=''
    document.getElementById("Bancodesc").options.length = 0
    document.getElementById('id_pago').value=''
    document.getElementById('BancoPago').style.display='none'
    
    document.getElementById('txt_desc').focus()
    document.getElementById('cierre').style.display='none'
}
</script>
<script>
function dEnter(event,opt) {
  if (event.keyCode === 13 && opt=='1') {
    // Se presionó la tecla "Enter"
    // insert_tablas()
    const ltabla = document.querySelector("#tablita")
    ltabla.innerHTML = ""
    document.getElementById('items_product').style.display='block'
    seek_call('1')
    // document.getElementById('winsale').style.display='block'
    
    // console.log("Se presionó la tecla Enter");
  }
 if(event.keyCode==13 && opt=='2'){
     seek_enter()
 } 

 
 if(event.keyCode==13 && opt=='3'){
    document.getElementById('txt_dir').focus()
 }
 if(event.keyCode==13 && opt=='4'){
    document.getElementById('txt_cel').focus()
 }
 if(event.keyCode==13 && opt=='5'){
    document.getElementById('txt_email').focus()
 }
 if(event.keyCode==13 && opt=='6'){
    document.getElementById('aceptarc').focus()
 }
}

</script>