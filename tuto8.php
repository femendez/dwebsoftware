<?php

use function PHPSTORM_META\map;

session_start();
require('../fpdf.php');
$empresa = $_SESSION['txt_rif_empresa'];
$fact = $_SESSION['nro_fact'];
$rif=$_SESSION['rif_supplier'];
class PDF extends FPDF
{
    // Cabecera de página
    function Headers($data)
    {
        require('../cnn/conn.php');
        $rif_e = $_SESSION['txt_rif_empresa'];
        $nro_fact = $_SESSION['nro_fact'];
        $nro_control = $_SESSION['nro_control'];
        $nro_fact = str_pad($nro_fact, 6, "0", STR_PAD_LEFT);
        $nro_control = str_pad($nro_control, 6, "0", STR_PAD_LEFT);
        $sql = "select a.*,b.txt_desc_corta from tempresa a inner join ttipo_doc b on a.cod_doc = b.cod_doc where a.txt_rif_Empresa ='" . $rif_e . "'";
        // echo $sql;
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $name = $row['txt_name'];
            $dir = $row['txt_dir'];
            $telf = $row['txt_telf'];
            $zona = $row['txt_zona_postal'];
            $objeto = $row['txt_razon_social'];
            $tipo = $row['txt_desc_corta'];
        }
        $sql = "Select a.* from tcliente a inner join ttmp_ventas b on a.txt_rif_empresa = b.txt_rif_empresa and b.txt_rif_cliente = a.txt_rif_comprador and a.txt_rif_empresa='" . $rif_e . "' and txt_nro_fact ='" . $nro_fact . "'; ";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $rif_c = $row['txt_rif_comprador'];
            $name_c = $row['txt_name'];
            $dir_c = $row['txt_dir'];
        }

        mysqli_close($conn);
        foreach ($data as $row) {
            $font_title = $row[10];
            $font_subtitle = $row[11];
            $font_other = $row[12];
            $font_fact = $row[35];
            $font_rif = $row[37];
            $snlogo = $row[33];
            $sntitulo = $row[30];
            $snrif = $row[31];
            $sndir = $row[32];
            $snfact = $row[23];
            $sncontrol = $row[24];
            $sncambia = $row[25];
        }
        // Logo
        // $this->Image('logo.png', 10, 8, 20);
        // Arial bold 15
        $this->SetFont('Arial', 'B', $font_title);
        // Movernos a la derecha
        // Título
        if ($sntitulo != 0) {
            $this->SetTextColor(0, 0, 255);
            $this->MultiCell(0, 5,  utf8_decode(strtoupper($name)), 0, 'C');
        }
        if ($snrif != 0) {
            $this->SetFont('Arial', 'B', $font_rif);
            $this->SetTextColor(0, 0, 0);
            $this->MultiCell(0, 4, $tipo . $rif_e, 0, 'C');
        }
        if ($sndir) {
            $this->SetFont('Arial', 'B', $font_other);
            $this->MultiCell(0, 4, utf8_decode(strtoupper($dir)),  0, 'C');
        }
        // Salto de línea
        // $this->Ln();
        if ($snfact != 0) {
            $this->SetFont('Arial', 'B', $font_fact);
            $this->Cell(0, 5, 'Nro Factura 00-' . $nro_fact, 0, 0, 'L');
        }
        if ($sncontrol != 0) {
            $this->Cell(0, 5, 'Nro Control 00-' . $nro_control, 0, 0, 'R');
        }
        if ($sncambia != 0) {
            if ($snfact != 0) {
                $this->Cell(0, 5, 'Nro Control 00-' . $nro_control, 0, 0, 'L');
            }
            if ($sncontrol != 0) {
                $this->Cell(0, 5, 'Nro Factura 00-' . $nro_fact, 0, 0, 'R');
            }
        }
        $this->Ln();
        $this->SetFont('Arial', '', $font_subtitle);
        // $this->Ln(4);
        $this->Cell(0, 5, utf8_decode(strtoupper('Nombre Razon Social: ' . $name_c)), 0, 0, 'L');
        $this->Cell(0, 5, utf8_decode(strtoupper('Rif/Pass/: ' . $rif_c)), 0, 0, 'R');
        $this->Ln(4);
        $this->Cell(0, 5, utf8_decode('Dirección:' . strtoupper($dir_c)),  0, 0, 'L');
        $this->Ln(4);
    }

    // Pie de página
    function Footer()
    {
        // Posición: a 1,5 cm del final
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Número de página
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }


    function LoadData()
    {
        require('../cnn/conn.php');
        $sql = "Select a.cant,b.txt_desc,b.pje_iva,a.imp_precio,a.imp_sub_total from ttmp_ventas a inner join tdesc_producto b on a.txt_rif_empresa = b.txt_rif_empresa and a.cod_producto = b.cod_producto or a.cod_bar = b.cod_bar  where a.txt_rif_empresa ='" . $_SESSION['txt_rif_empresa'] . "' and txt_nro_fact='" . $_SESSION['nro_fact'] . "'";
        // echo $sql;
        // Leer las líneas del fichero
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_all($result);
            mysqli_close($conn);
            return $data;
        }
        mysqli_close($conn);
    }

    function LoadConf_Pdf()
    {
        require('../cnn/conn.php');
        $sql = "Select * from tconf_pdf where txt_rif_empresa ='" . $_SESSION['txt_rif_empresa'] . "'";
        // echo $sql;
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $dataC = mysqli_fetch_all($result);
            mysqli_close($conn);
            return $dataC;
        }
        mysqli_close($conn);
    }

    function BasicTable($header, $data, $dataC, $ancho_c, $font)
    {
        // Cabecera
        foreach ($dataC as $row) {
            $left = $row[6];
            $rigth = $row[7];
            $top = $row[8];
            $text = $row[26];
            $text1 = $row[27];
            $ancho_c[0] = $row[16];
            $ancho_c[1] = $row[17];
            $ancho_c[3] = $row[14];
            $ancho_c[4] = $row[15];
            $exp_Moneda = $row[4];
            $exp_MonedaN = $row[5];
            $font = $row[12];
            $ancho_p = $row[2];
            $sn_nota = $row[28];
            $sn_providencia = $row[29];
            $space_header = $row[36];
            $max_line = $row[3];
            $IGTF = $row[38];
        }
        include('../cnn/conn.php');
        
        $sql = "select * from timpuestos where txt_rif_empresa ='" . $_SESSION['txt_rif_empresa'] . "' and txt_desc = 'IGTF'";
        // echo $sql;
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $pje_IGTF = $row['pje_iva'];
        }
        
        
        $sql = "select imp_tipo_cambio,moneda from ttipo_cambio where txt_rif_empresa ='" . $_SESSION['txt_rif_empresa'] . "' and moneda in('USD','PES') order by fec_reg desc";
        // echo $sql;
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $imp_cambio = $row['imp_tipo_cambio'];
            // $moneda = $row['moneda'];
        }
        
        
        
        
        // $sql_table = "CREATE TEMPORARY TABLE tmpventasprint AS select txt_rif_empresa, txt_rif_cliente, item, fec_fact, txt_nro_fact, cod_producto, cod_bar, cant, imp_precio, imp_iva, imp_sub_total, pje_iva, txt_nro_control, txt_users, sn_activo FROM ttmp_ventas where txt_rif_empresa ='" . $_SESSION['txt_rif_empresa'] . "' and txt_nro_fact ='" . $_SESSION['nro_fact'] . "'; select * from tmpventasprint where txt_rif_empresa='" . $_SESSION['txt_rif_empresa'] . "' and txt_nro_fact ='" . $_SESSION['nro_fact'] . "'   ";
        // echo $sql_table;
        mysqli_close($conn);
        $index = 0;
        foreach ($header as $col) {
            if ($index > 2)
                $this->Cell(5 + $ancho_c[$index], 4, utf8_decode($col) . ' ' . $exp_Moneda, 'T', 0, 'C');
            else
                $this->Cell(5 + $ancho_c[$index], 4, utf8_decode($col), 'T', 0, 'L');
            $index += 1;
        }
        $this->Ln();
        $this->cell(0, 0, '', 'T');

        $this->SetMargins($left, $top, $rigth);
        $this->Ln();
        // Datos
        $index = 0;
        $imp_suma = 0;
        $imp_exento = 0;
        $imp_iva = 0;
        $imp_base_iva = 0;
        $this->SetFont('Arial', '', $font);
        $ancho_W = ($font * 2.5) / 16;
        $nro_line = 0;
        foreach ($data as $row) {
            if (trim(strlen($row[1])) > $ancho_c[1] / $ancho_W) {
                $an = ($ancho_c[1] / $ancho_W) - 2;
                $this->Cell(5 + $ancho_c[0], 4, '', 0, 0, 'R');
                $this->Cell(5 + $ancho_c[1], 4, trim(substr(utf8_decode($row[1]), 0, $an)), 0, 0, 'L');
                $this->Cell(5 + $ancho_c[2], 4, '', 0, 0, 'R');
                $this->Cell(5 + $ancho_c[3], 4, '', 0, 0, 'R');
                $this->Cell(5 + $ancho_c[4], 4, '', 0, 0, 'R');
                $this->Ln();
                $this->Cell(5 + $ancho_c[0], 4, $row[0], 0, 0, 'R');
                $this->Cell(5 + $ancho_c[1], 4, trim(substr(utf8_decode($row[1]), $an, 80)), 0, 0, 'L');
                if ($row[2] != 0) {
                    $this->Cell(5 + $ancho_c[2], 4, utf8_decode(number_format($row[2], 2, ',', '.')), 0, 0, 'R');
                } else {
                    $this->SetFont('Arial', '', 6);
                    $this->Cell(5 + $ancho_c[2], 4, 'Exento', 0, 0, 'R');
                    $this->SetFont('Arial', '', $font);
                }
                $sub = $row[0] * $row[3];
                // $this->Cell(5 + $ancho_c[2], 4, $row[2], 0, 0, 'R');
                $this->Cell(5 + $ancho_c[3], 4, utf8_decode(number_format($row[3], 2, ',', '.')), 0, 0, 'R');
                $this->Cell(5 + $ancho_c[4], 4, utf8_decode(number_format($sub, 2, ',', '.')), 0, 0, 'R');
                // $this->Ln();
                // $this->Cell(5 + $ancho_c[1], 4, $ancho_c[1] / $ancho_W, 0, 0, 'R');
                $nro_line += 2;
            } else {
                $this->Cell(5 + $ancho_c[0], 4, utf8_decode($row[0]), 0, 0, 'R');
                $this->Cell(5 + $ancho_c[1], 4, trim(utf8_decode($row[1])), 0, 0, 'L');
                if ($row[2] != 0) {
                    $this->Cell(5 + $ancho_c[2], 4, utf8_decode(number_format($row[2], 2, ',', '.')), 0, 0, 'R');
                } else {
                    $this->SetFont('Arial', '', 6);
                    $this->Cell(5 + $ancho_c[2], 4, 'Exento', 0, 0, 'R');
                    $this->SetFont('Arial', '', $font);
                }
                $sub = $row[0] * $row[3];
                $this->Cell(5 + $ancho_c[3], 4, utf8_decode(number_format($row[3], 2, ',', '.')), 0, 0, 'R');
                $this->Cell(5 + $ancho_c[4], 4, utf8_decode(number_format($sub, 2, ',', '.')), 0, 0, 'R');
                $nro_line += 1;
            }

            $imp_suma += $sub;
            $imp_iva += $row[4] * $row[2] / 100;
            // $imp_base_iva = $imp_suma - $imp_base_iva;
            if ($row[2] == 0) {
                $imp_exento += $sub;
            } else {
                $imp_base_iva += $sub;
            }
            $this->Ln();

            if ($nro_line > $max_line - 1 && $imp_suma > 0) {
                $this->SetLeftMargin($left * 2);
                $this->SetRightMargin($rigth * 2);
                $this->cell(0, 0, '', 'T');
                $this->Ln();
                if ($sn_providencia != 0) {
                    $this->SetFont('Arial', '', 6);
                    $text = $text . '   Importe Cambio USD: ' . number_format($imp_cambio, 4, ',', '.');
                    $this->MultiCell(0, 3, utf8_decode($text), 0, 'C');
                }

                $this->SetFont('Arial', 'B', $font);
                $imp_Total = $imp_exento + $imp_base_iva + $imp_iva;
                $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Exento ' . $exp_MonedaN, 'T', 0, 'L');
                $this->Cell(5, 4, utf8_decode(number_format($imp_exento * $imp_cambio, 2, ',', '.')), 'T', 0, 'L');

                $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Exento ' . $exp_Moneda, 'T', 0, 'R');
                $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_exento, 2, ',', '.')), 'T', 0, 'R');
                $this->Ln();
                $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Importe IVA ' . $exp_MonedaN, 0, 0, 'L');
                $this->Cell(5, 4, utf8_decode(number_format($imp_iva * $imp_cambio, 2, ',', '.')), 0, 0, 'L');
                $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Importe IVA ' . $exp_Moneda, 0, 0, 'R');
                $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_iva, 2, ',', '.')), 0, 0, 'R');
                $this->Ln();
                $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Base Imponible ' . $exp_MonedaN, 0, 0, 'L');
                $this->Cell(5, 4, utf8_decode(number_format($imp_base_iva * $imp_cambio, 2, ',', '.')), 0, 0, 'L');
                $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Base Imponible ' . $exp_Moneda, 0, 0, 'R');
                $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_base_iva, 2, ',', '.')), 0, 0, 'R');
                $this->Ln();
                $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Importe Sub-Total ' . $exp_MonedaN, 0, 0, 'L');
                $this->Cell(5, 4, utf8_decode(number_format($imp_suma * $imp_cambio, 2, ',', '.')), 0, 0, 'L');
                $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Importe Sub-Total ' . $exp_Moneda, 0, 0, 'R');
                $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_suma, 2, ',', '.')), 0, 0, 'R');
                $this->Ln();
                $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Importe Total ' . $exp_MonedaN, 0, 0, 'L');
                $this->Cell(5, 4, utf8_decode(number_format($imp_Total * $imp_cambio, 2, ',', '.')), 0, 0, 'L');
                $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Importe Total ' . $exp_Moneda, 0, 0, 'R');
                $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_Total, 2, ',', '.')), 0, 0, 'R');
                if ($sn_nota != 0) {
                    $this->ln();
                    $this->cell(0, 0, '', 'T');
                    $this->ln();
                    $this->SetLeftMargin($left * 2);
                    $this->SetRightMargin($rigth * 2);
                    $this->SetFont('Arial', '', 6);
                    $this->MultiCell(0, 3, utf8_decode($text1), 0, 'C');
                    $this->cell(0, 0, '', 'T');
                }

                $this->AddPage();
                $this->Headers($dataC);
                $index = 0;
                foreach ($header as $col) {
                    if ($index > 2)
                        $this->Cell(5 + $ancho_c[$index], 4, utf8_decode($col) . ' ' . $exp_Moneda, 'T', 0, 'C');
                    else
                        $this->Cell(5 + $ancho_c[$index], 4, utf8_decode($col), 'T', 0, 'L');
                    $index += 1;
                }
                $this->Ln();
                $this->cell(0, 0, '', 'T');

                $this->SetMargins($left, $top, $rigth);
                $this->Ln();
                // Datos
                $index = 0;
                $imp_suma = 0;
                $imp_exento = 0;
                $imp_iva = 0;
                $imp_base_iva = 0;
                $this->SetFont('Arial', '', $font);
                $ancho_W = ($font * 2.5) / 16;
                $nro_line = 0;
            }
        }
        if ($nro_line < $max_line) {
            for ($i = $nro_line; $i <= $max_line; ++$i) {
                $this->Ln();
            }
        }
        if ($imp_suma > 0) {
            // $this->SetMargins($left, $top, $rigth);
            $this->SetLeftMargin($left * 2);
            $this->SetRightMargin($rigth * 2);
            $this->cell(0, 0, '', 'T');
            $this->Ln();
            if ($sn_providencia != 0) {
                $this->SetFont('Arial', '', 6);
                $text = $text . '   Importe Cambio USD: ' . number_format($imp_cambio, 4, ',', '.');
                $this->MultiCell(0, 3, utf8_decode($text), 0, 'C');
            }

            $this->SetFont('Arial', 'B', $font);
            $imp_Total = $imp_exento + $imp_base_iva + $imp_iva;
            $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Exento ' . $exp_MonedaN, 'T', 0, 'L');
            $this->Cell(5, 4, utf8_decode(number_format($imp_exento * $imp_cambio, 2, ',', '.')), 'T', 0, 'L');

            $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Exento ' . $exp_Moneda, 'T', 0, 'R');
            $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_exento, 2, ',', '.')), 'T', 0, 'R');
            $this->Ln();
            $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Importe IVA ' . $exp_MonedaN, 0, 0, 'L');
            $this->Cell(5, 4, utf8_decode(number_format($imp_iva * $imp_cambio, 2, ',', '.')), 0, 0, 'L');
            $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Importe IVA ' . $exp_Moneda, 0, 0, 'R');
            $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_iva, 2, ',', '.')), 0, 0, 'R');
            $this->Ln();
            $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Base Imponible ' . $exp_MonedaN, 0, 0, 'L');
            $this->Cell(5, 4, utf8_decode(number_format($imp_base_iva * $imp_cambio, 2, ',', '.')), 0, 0, 'L');
            $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Base Imponible ' . $exp_Moneda, 0, 0, 'R');
            $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_base_iva, 2, ',', '.')), 0, 0, 'R');
            $this->Ln();
            $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Importe Sub-Total ' . $exp_MonedaN, 0, 0, 'L');
            $this->Cell(5, 4, utf8_decode(number_format($imp_suma * $imp_cambio, 2, ',', '.')), 0, 0, 'L');
            $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Importe Sub-Total ' . $exp_Moneda, 0, 0, 'R');
            $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_suma, 2, ',', '.')), 0, 0, 'R');
//  echo $IGTF;           
            if($IGTF==1){
                $this->Ln();
                $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'IGTF '.$pje_IGTF. '% Importe ' . $exp_MonedaN, 0, 0, 'L');
                $this->Cell(5, 4, utf8_decode(number_format($imp_Total * $pje_IGTF*$imp_cambio/100, 2, ',', '.')), 0, 0, 'L');
                $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'IGTF ' . $pje_IGTF . '% Importe ' . $exp_Moneda, 0, 0, 'R');
                $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_Total* $pje_IGTF/100, 2, ',', '.')), 0, 0, 'R');
            }


            
            $this->Ln();
            $this->Cell(7 + $ancho_c[2] + $left * 2 + $rigth * 2, 4, 'Importe Total ' . $exp_MonedaN, 0, 0, 'L');
            $this->Cell(5, 4, utf8_decode(number_format($imp_Total * $imp_cambio, 2, ',', '.')), 0, 0, 'L');
            $this->Cell(5 + $ancho_c[1] + $left * 3 + 3, 4, 'Importe Total ' . $exp_Moneda, 0, 0, 'R');
            $this->Cell(5 + $ancho_c[4] - $left, 4, utf8_decode(number_format($imp_Total, 2, ',', '.')), 0, 0, 'R');
            if ($sn_nota != 0) {
                $this->ln();
                $this->cell(0, 0, '', 'T');
                $this->ln();
                $this->SetLeftMargin($left * 2);
                $this->SetRightMargin($rigth * 2);
                $this->SetFont('Arial', '', 6);
                $this->MultiCell(0, 3, utf8_decode($text1), 0, 'C');
                $this->cell(0, 0, '', 'T');
            }
            $this->ln($space_header);
        }
    }
}


$header = array('Cant', 'Descripción', '%IVA', 'Precio ', 'Sub-Total');





// Creación del objeto de la clase heredada
require('../cnn/conn.php');

$sql = "select * from tconf_pdf where txt_rif_empresa ='" . $_SESSION['txt_rif_empresa'] . "'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $alto = $row['alto_p'];
    $ancho = $row['ancho_p'];
    $doble_p = $row['doble_p'];
    mysqli_close($conn);
    $pdf = new PDF('P', 'mm', array($alto, $ancho));
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $font = 8;
    $data = $pdf->LoadData();
    $datos = $pdf->LoadConf_Pdf();
    $pdf->Headers($datos);
    $ancho_c = array(10, 110, 10, 20, 20);
    $pdf->BasicTable($header, $data, $datos, $ancho_c, $font);
    if ($doble_p != 0) {
        $pdf->ln();
        $pdf->Headers($datos);
        $pdf->BasicTable($header, $data, $datos, $ancho_c, $font);
    }
    
    $url='../email_pdf/' . $empresa . '/';
    $files=$empresa . '-' . $fact . '.pdf';
    $pdf->Output('F',$url . $files);
  
    // $pdf->Output();
    mysqli_close($conn);
    
    
    
    //--------------------------
    require('../cnn/conn.php');
    require_once('../phpmailer/phpmailer.php');
    require_once('../phpmailer/smtp.php');
    $emailAttachment = $pdf->Output('','S');
    $sql="Select * from tcliente where txt_rif_empresa ='".$empresa."' and txt_rif_comprador ='".$rif."'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $email = $row['txt_email'];
        $txt_name = $row['txt_name'];
        
        $mail = new PHPMailer();
        //From email address and name
        $mail->From = $email;
        $mail->FromName = $txt_name;
        
        //To address and name
        $mail->addAddress("dbwebsoftware.com");
        
        //Address to which recipient will reply
        
        //Send HTML or Plain Text email
        $mail->isHTML(true);
        
        $mail->Subject = "Subject Text";
        $mail->Body = $message;
        $mail->AltBody = "This is the plain text version of the email content";
        $mail->AddStringAttachment($emailAttachment, 'file.pdf', 'base64', 'application/pdf');// attachment
        // if(!$mail->send()) 
        // {
        //     echo "Mailer Error: " . $mail->ErrorInfo;
        // } 
        // else 
        // {
        //     echo "Message has been sent successfully";
        // }
        
    }
    $pdf->Output();
    //--------------------------
    
    mysqli_close($conn);
    
    
    
   
} else {
    mysqli_close($conn);
}
