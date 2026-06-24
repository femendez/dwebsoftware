<?php
session_start();
if (!isset($_SESSION['txt_rif_Empresa'])) {
    echo '<script language="javascript">alert("No hay Conexion");windows.location.href="/excel/cargaexcel.php"</script>';
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/read-excel-file@5.x/bundle/read-excel-file.min.js"> </script>
    <script src="https://unpkg.com/exceljs/dist/exceljs.min.js"></script>
    <link rel="stylesheet" href="./css/styles.css">
    <script src="./js/functions.js"></script>
    <title>Document</title>
</head>

<body>
    <script>
        $empresa = <?php echo $_SESSION['txt_rif_empresa']; ?>;
    </script>
    <div class="div-90">
        <input type="file" id="excel-input" class="files" onclick="excel_files('1');" accept=".xlsx">
        <textarea name="" id="header1" cols="60" rows="1" class="div-30" hidden></textarea>
        <input type="button" class="btn--radius2" value="  Salir  ">
        <input type="button" class="btn--radius2" value="  Reverzar Datos  ">
        <input type="button" class="btn--radius2" value="Cargar Plantilla" id="cargue" onclick="load_excel();">

    </div>
    <div class="div-90" style="margin-right: 10px;">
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