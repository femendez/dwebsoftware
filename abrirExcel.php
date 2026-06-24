<?php
session_start();
if (!isset($_SESSION['txt_rif_empresa'])) {
    header('location:index.php');
}
?>
<!-- // ***************************************************************************************
// * Nombre:abrirexcel.php
// * Funcionalidad:importar datos generales inventarios, proveedores y clientes desde excel
// * creado: felix roman mendez zambrano // frmz/18/08/2023
// *
// **************************************************************************************** -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/read-excel-file@5.x/bundle/read-excel-file.min.js"> </script>
    <!--<script src="https://unpkg.com/exceljs/dist/exceljs.min.js"></script>-->
    <link rel="shortcut icon" href="./img/dbweb.ico">
    <link rel="stylesheet" href="./css/styles.css">
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script src="./js/functions.js"></script>
    <script src="./js/functioninven.js"></script>
    <script>
        window.onload = function() {
            PlantillasPendientes();
        }
    </script>
    <title>Importar Datos Excel</title>
</head>

<body>
    <script>
        $empresa = <?php echo $_SESSION['txt_rif_empresa']; ?>;
    </script>
    <div class="div-90">
        <input type="file" class="btn--radius2" name="excel-input" id="excel-input" onclick="excel_files('1')" accept=".xlsx">
        <input type="button" class="btn--radius2" value="Cargar Plantilla" id="cargue" onclick="load_excel();PlantillasPendientes();">
        <input type="button" class="btn--radius2" value="Eliminar Planilla" id="cargue" onclick="Delete_Planilla();">
        <input type="button" class="btn--radius2" value="Procesar" id="Excelpediente" onclick="Actualiza();" style="float:left" hidden>
        <input type="button" class="btn--radius2" value="Inicio" id="cargue" onclick="location.replace('index.php');">

        <!--<input type="button" class="btn--radius2" value="Probar" id="cargue" onclick="prueba('12');">-->


        <select name="ListExcel" id="ListExcel" class="text-margin-two">

        </select>
        <label style="color:white"> Usuario:</label>
        <label id="user" style="color:white">
            <?php echo $_SESSION['nombreusuario'] ?>
        </label>
    </div>

    <textarea name="" id="header1" cols="60" rows="3" class="div-30" hidden></textarea>
    <input type="text" id="cargado" hidden>
    <div class="div-90">
        <table id="showTable">
            <thead id="titulo">
                <tr>

                </tr>
            </thead>
            <tbody id="tablita">

            </tbody>
        </table>
    </div>
</body>

</html>