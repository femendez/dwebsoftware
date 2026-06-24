<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <script>
        $empresa = <?php echo $_SESSION['txt_rif_empresa']; ?>
    </script>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <script src="./js/jquery.min.js"></script>
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script src="./js/general.js" type="text/javascript"></script>

    <title>Pruebas</title>

</head>

<body>
    <br>
    <div class="div-35">
        <textarea name="" id="txt_desc" class="text-margin" cols="30" rows="30" onblur="buscar();" required></textarea>
        <!--input type="text" class="text-margin" id="txt_desc" placeholder="Ingresar Descripcion" onblur="buscar();" required /-->

    </div>
</body>

</html>