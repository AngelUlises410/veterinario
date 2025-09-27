<?php
require('./PDF/fpdf.php');

class PDF extends FPDF {
    private $primeraPagina;

    function __construct(){
        parent::__construct();
        $this->primeraPagina = true;
    }

    function Header(){
        if ($this->primeraPagina) {
            $this->Image('./img/logo9.png', 85, 19, 40); //aqui colocamos la imagen de la hoja
            $this->SetFont('Arial','B',14); 
            $this->Cell(0,10, utf8_decode('Reporte Final de trabajo'), 0,1,'C'); //aqui escribimos el texto principal del logo 
            $this->Ln(40);
        }

        $this->primeraPagina = false;
    }

    function Footer(){
        date_default_timezone_set('America/Mexico_City');
        $this->SetY(-15);
        $this->SetFont('Arial','I',9);
        $this->Cell(0,10, utf8_decode('Página ').$this->PageNo().'/{nb}',0,0,'C');
        $this->Cell(0, 10, utf8_decode('Fecha de impresión: ').date('d/m/Y H:i:s'), 0, 0, 'R');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

// Encabezados de tabla
$pdf->SetFillColor(120,200,120);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(5,8,  'ID',1,0,'C',1);
$pdf->Cell(20,8, utf8_decode('Nombre'),1,0,'C',1);
$pdf->Cell(20,8, utf8_decode('Apellido1'),1,0,'C',1);
$pdf->Cell(20,8, utf8_decode('Apellido2'),1,0,'C',1);
$pdf->Cell(40,8, utf8_decode('Dirección'),1,0,'C',1);
$pdf->Cell(23,8, utf8_decode('Teléfono'),1,0,'C',1);
$pdf->Cell(60,8, 'Email',1,1,'C',1);

include('../conexion/db.php');

$consulta = "SELECT * FROM clientes";
$resultado = mysqli_query($conexion, $consulta);

$pdf->SetFillColor(240,245,255);
$pdf->SetTextColor(0,0,0);

while($row = $resultado->fetch_assoc()){
    $pdf->Cell(5,8, $row['id_cliente'],1,0,'C',0);
    $pdf->Cell(20,8, utf8_decode($row['nombre']),1,0,'C',0);
    $pdf->Cell(20,8, utf8_decode($row['apellido_primero']),1,0,'C',0);
    $pdf->Cell(20,8, utf8_decode($row['apellido_segundo']),1,0,'C',0);
    $pdf->Cell(40,8, utf8_decode($row['direccion']),1,0,'C',0);
    $pdf->Cell(23,8, utf8_decode($row['telefono']),1,0,'C',0);
    $pdf->Cell(60,8, utf8_decode($row['email']),1,1,'C',0);
}

$pdf->Output();
?>
