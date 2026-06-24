<?php


// require('../fpdf.php');
require "../code128.php";
require('../cnn/conn.php');




if(isset($_POST['fec_inicio'])){
    $empresa=$_POST['txtempresa'];
    $fec_inicio=$_POST['fec_inicio'];
    $fec_final=$_POST['fec_final'];
    
    $sql="select a.*, b.txt_desc_corta from tempresa a inner join ttipo_doc b on a.cod_doc = b.cod_doc where txt_rif_empresa ='".$empresa."'";
    // echo $sql;
    $result=mysqli_query($conn,$sql);
    if (mysqli_num_rows($result) > 0) {
        $row=mysqli_fetch_assoc($result);
        $name=$row['txt_name'];
        $tdoc=$row['txt_desc_corta'];
    }
    // echo'si hay datos enviados post';
    
}else{
    $fec_inicio='2023-01-28 00:00:00';
    $fec_final='2023-11-28 23:00:00';
    $empresa='930293784';//$_SESSION ['txt_rif_empresa'];
}

// echo $sql;

$pdf = new PDF_Code128('P', 'mm', array(240,260));
$pdf->SetMargins(7, 10, 7);
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(0, 0, 0);

$pdf->Cell(35,5, utf8_decode($name), 0, 0, 'L');
$pdf->Ln();
$pdf->Cell(35,5, utf8_decode($tdoc.$empresa), 0, 0, 'L');
$pdf->Ln();
$pdf->Cell(15, 5, utf8_decode(strtoupper('Reporte de ventas')), 0, 0, 'L');
$pdf->Ln();
$pdf->Cell(5,5,utf8_decode(strtoupper('DESDE LA FECHA '.$fec_inicio .' HASTA LA FECHA '.$fec_final)), 0, 0, 'L');
$pdf->Ln();
$pdf->Ln(); 
// txt_desc	
// imp__venta	
// imp_iva	
// imp_sub_total	
// utilidad_bruto	
// utilidad_neta	
// imp_iva_pagado	
// imp_iva_x_pagar

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(32, 100, 210);

$sql="SELECT b.txt_desc, round(sum(a.cant*imp_precio),2) as imp_venta, round(sum(a.cant*imp_precio*(a.pje_iva/100)),2) as imp_iva, round(sum(a.cant*imp_precio*(1+(a.pje_iva/100))),2) as imp_sub_total , ";
$sql .=" round(sum(a.imp_precio*a.cant - c.imp_precio_compra*a.cant),2) as utilidad_bruto, round(sum(a.imp_precio/(1+(a.pje_iva/100))*a.cant - c.imp_precio_compra/(1+(a.pje_iva/100))*a.cant),2) utilidad_neta,";
$sql.="round(sum(a.cant*c.imp_precio_compra*(a.pje_iva/100)),2) as imp_iva_pagado,round(sum(a.cant*c.imp_precio_compra*(a.pje_iva/100))-sum(a.cant*a.imp_precio*(a.pje_iva/100)),2) imp_iva_x_pagar FROM this_ventas";
$sql.=" a inner join ttipo_pago b on a.cod_pago = b.cod_pago inner join tcomprar c on a.txt_rif_empresa = c.txt_rif_empresa and a.cod_producto=c.cod_producto and a.txt_cod_barra = c.cod_bar ";
$sql.=" where a.txt_rif_empresa ='".$empresa."' and a.fec_reg BETWEEN '".$fec_inicio."' and '".$fec_final."' GROUP BY a.cod_pago , a.pje_iva;";
// echo $sql;


$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $i=0;
    while ($fila = mysqli_fetch_assoc($result)) {
        if($i==0){
            $pdf->Cell(50,5,utf8_decode(strtoupper('FOMAR DE PAGO')),0,0,'L');
            $pdf->Cell(25,5,utf8_decode(strtoupper('VENTAS')),0,0,'R');
            $pdf->Cell(25,5,utf8_decode(strtoupper('IVA')),0,0,'R');
            $pdf->Cell(25,5,utf8_decode(strtoupper('SUBTOTAL')),0,0,'R');
            $pdf->Cell(25,5,utf8_decode(strtoupper('UT/BRUTA')),0,0,'R');
            $pdf->Cell(25,5,utf8_decode(strtoupper('UT/NETA')),0,0,'R');
            $pdf->Cell(25,5,utf8_decode(strtoupper('IVAp')),0,0,'R');
            $pdf->Cell(25,5,utf8_decode(strtoupper('IVAXP')),0,0,'R');
                                              
        }
        $pdf->Ln();
        $pdf->Cell(50,5,utf8_decode(strtoupper(utf8_decode($fila['txt_desc']))), 0, 0, 'L');
        $pdf->Cell(25,5 ,utf8_decode(strtoupper(utf8_decode($fila['imp_venta']))), 0, 0, 'R');
        if($fila['imp_iva']==0){
            $iva='exento';
            
        } else
        {
        $iva=$fila['imp_iva'];
        }
        $pdf->Cell(25,5, utf8_decode($iva), 0, 0, 'R');
        $pdf->Cell(25,5, utf8_decode($fila['imp_sub_total']), 0, 0, 'R');
        $pdf->Cell(25,5, utf8_decode($fila['utilidad_bruto']), 0, 0, 'R');
        $pdf->Cell(25,5, utf8_decode($fila['utilidad_neta']), 0, 0, 'R');
        $pdf->Cell(25,5, utf8_decode($fila['imp_iva_pagado']), 0, 0, 'R');
        $pdf->Cell(25,5, utf8_decode($fila['imp_iva_x_pagar']), 0, 0, 'R');
        $i+=1;
    }
    $pdf->Ln();
    $pdf->Ln();$pdf->Cell(195,5,utf8_decode('NOTA: los textos de encabezados estan cortados, por temas de ajustes visuales.'),0,0,'L');
    $pdf->Ln();$pdf->Cell(195,5,utf8_decode('UT/BRUTA: Se refiere a la utilidad bruta,es decir al monto de ventas incluido el IVA cobrado'),0,0,'L');
    $pdf->Ln();$pdf->Cell(195,5,utf8_decode('UT/NETA: refierente a la utilidad neta,es decir al monto de ventas excluyendo el IVA cobrado'),0,0,'L');
    $pdf->Ln();$pdf->Cell(195,5,utf8_decode('IVAp: IVA pagado por concepto de Ventas - IVA pagado por concepto de Compras '),0,0,'L');
    $pdf->Ln();$pdf->MultiCell(195,5,utf8_decode('IVAXP: IVA que se deberia pagar este IVA se calcula en base al monto total de las compras del los productos en los inventarios'),0,0,0,'L');
    $pdf->Ln();$pdf->MultiCell(195,5,utf8_decode('Se ven reflejadas todas las operaciones de ventas discrimándolas por tipo de operación'),0,0,0,'L');
    mysqli_close($conn);
} else {
    mysqli_close($conn);
}

$pdf->Output();



