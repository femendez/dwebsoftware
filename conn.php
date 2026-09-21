<?php

//use LDAP\Result;
session_start();


$servername = "host17.latinoamericahosting.com";
$database = "dbwebsof_development";
$username = "dbwebsof_fmendez";
$password = "5O]#{V1b{oS(";
// Create connection

//$conn = mysqli_connect('host17.latinoamericahosting.com', 'dbwebsof_fmendez', '5O]#{V1b{oS(', 'dbwebsof_development');

$_SESSION['login'] = false;
//$conn = mysqli_connect('host17.latinoamericahosting.com', 'dbwebsof_development', '5O]#{V1b{oS(', 'dbwebsof_development');
$conn = mysqli_connect('localhost', 'fmendez', 'M@ncior01', 'dwebsofware');
if (!$conn) {
    echo '<script language="javascript">alert("No hay Conexion");windows.location.href="../index.php"</script>';
} else {

    if (isset($_POST['users']) && isset($_POST['pass'])) {
        $user = $_POST['users'];
        $pass = $_POST['pass'];
        $sql = "select a.*, b.txt_name as name from tusers a inner join tempresa b on a.txt_rif_empresa = b.txt_rif_empresa where a.txt_name ='" . $user . "' and a.txt_pass ='" . $pass . "'";

        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            if (!isset($_SESSION['count'])) {
                ++$_SESSION['count'];
            }
            if ($_SESSION['count'] < 3) {
                ++$_SESSION['count'];
                $_SESSION['nombreusuario'] = $user;
                $_SESSION['txt_rif_empresa'] = $row['txt_rif_empresa'];
                $_SESSION['txtname'] = $row['name'];
                $_SESSION['login'] = true;
                $sesion = $_SESSION['count'];
            } else {
                mysqli_close($conn);
                header('location: /index.php');
                //echo '<script language="javascript">alert("Execede el limintes de Conexion por usuarios");window.location.href="../index.php"</script>';
            }
            mysqli_close($conn);
            $url = "../index.php";
            header("location:" . $url);
            //header('location: /index.php');
            //echo '<script language="javascript">window.location.href="../index.php"</script>';
        }
    }
}
