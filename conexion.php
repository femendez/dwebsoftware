<?php
$servername = "host17.latinoamericahosting.com";
$database = "dbwebsof_deliverys";
$username = "dbwebsof_fmendez";
$password = "5O]#{V1b{oS(";
// $servername = "localhost";
// $database = "delivery_app";
// $username = "root";
// $password = "";
    $conn = mysqli_connect($servername,$username,$password,$database);
    // $conn=mysqli_connect($host,$user,$pass,$db);
    if(!$conn){
        die('fallo en conexion'.mysqli_error());
    }
    // else{
    //     $sql="select * from tuser";
    //     $res=mysqli_query($conn,$sql);
    //     var_dump($res);
    // echo "conexion exitosa";
    // }
    // mysqli_close($conn);
?>