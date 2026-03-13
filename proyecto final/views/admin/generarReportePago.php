<?php
ob_start();

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../controllers/pagosAdmin.php';
require_once '../../herramientas/fpdf186/fpdf.php';

$tipo_cambio = 6.96;

// Función para obtener nombre de mes en español
function nombreMes($num) {
    $meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
    return $meses[$num - 1] ?? '';
}

// Obtener mes desde GET o mes actual por defecto
$mesSeleccionado = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('n');

// Filtrar pagos por mes
function filtrarPagosPorMes($pagos, $mes) {
    return array_filter($pagos, function($pago) use ($mes) {
        $mesPago = (int)date('n', strtotime($pago['fecha']));
        return $mesPago === $mes;
    });
}

$pagosFiltrados = filtrarPagosPorMes($pagos, $mesSeleccionado);

class PDF extends FPDF {
    private $background_path = '../../img/logo/vertical.png';
    private $has_background = false;

    public function __construct($orientation='P', $unit='mm', $size='A4') {
        parent::__construct($orientation, $unit, $size);
        $this->has_background = @file_exists($this->background_path);
    }

    // Sobreescribir AddPage para fondo en todas las páginas
    function AddPage($orientation='', $size='', $rotation=0) {
        parent::AddPage($orientation, $size, $rotation);
        if ($this->has_background) {
            $this->Image($this->background_path, 0, 0, 297, 210); // Ajuste para Landscape A4
        }
    }

    // UTF-8 compatible Cell
    function Cell($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='') {
        if(function_exists('iconv')){
            $txt_conv = @iconv('UTF-8','windows-1252//TRANSLIT',$txt);
            if($txt_conv !== false) $txt = $txt_conv;
        }
        parent::Cell($w,$h,$txt,$border,$ln,$align,$fill,$link);
    }

    function MultiCell($w, $h, $txt, $border=0, $align='J', $fill=false) {
        if(function_exists('iconv')){
            $txt_conv = @iconv('UTF-8','windows-1252//TRANSLIT',$txt);
            if($txt_conv !== false) $txt = $txt_conv;
        }
        parent::MultiCell($w, $h, $txt, $border, $align, $fill);
    }

    // Header
    function Header() {
        global $mesSeleccionado;

        if($this->has_background) {
            // Imagen de fondo
            $this->Image($this->background_path, 0, 0, 297, 210); // Landscape A4
        }

        // Capa semitransparente detrás del título
        $this->SetFillColor(255, 255, 255, 50); // blanco con transparencia aproximada
        $this->Rect(0, 5, 297, 20, 'F'); // fondo para encabezado

        $this->SetFont('Arial','B',16);
        $this->SetTextColor(89,25,2);
        $this->Cell(0,10,'Reporte de Pagos - '.nombreMes($mesSeleccionado),0,1,'C');
        $this->Ln(5);
    }

    // Footer
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(89,25,2);
        $this->Cell(0,10,'Página '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

// Crear PDF en horizontal (Landscape)
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);

// Cabecera de la tabla
$header = ['Hotel', 'Habitación', 'Método Pago', 'Monto (USD)', 'Monto (Bs)', 'Fecha', 'Estado'];
$w = [70, 30, 40, 30, 30, 50, 30];

// Encabezados
$pdf->SetFillColor(217,111,50);
$pdf->SetTextColor(255,255,255);
foreach($header as $i => $col) {
    $pdf->Cell($w[$i], 10, $col, 1, 0, 'C', true);
}
$pdf->Ln();

$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0,0,0);

if (count($pagosFiltrados) === 0) {
    $pdf->Cell(array_sum($w), 10, 'No se encontraron pagos para este mes.', 1, 0, 'C');
} else {
    $fill = false;
    foreach($pagosFiltrados as $pago) {
        $fill = !$fill;
        $pdf->SetFillColor($fill ? 255 : 255, $fill ? 248 : 255, $fill ? 231 : 255);

        $pdf->Cell($w[0], 10, $pago['nombre_hotel'], 1,0,'L',true);
        $pdf->Cell($w[1], 10, $pago['numero_habitacion'], 1,0,'C',true);
        $pdf->Cell($w[2], 10, $pago['metodo_pago'], 1,0,'C',true);
        $pdf->Cell($w[3], 10, '$'.number_format($pago['monto_total'],2), 1,0,'R',true);
        $pdf->Cell($w[4], 10, 'Bs '.number_format($pago['monto_total']*$tipo_cambio,2), 1,0,'R',true);
        $pdf->Cell($w[5], 10, date('d/m/Y H:i', strtotime($pago['fecha'])), 1,0,'C',true);
        $pdf->Cell($w[6], 10, ucfirst($pago['estado']), 1,0,'C',true);
        $pdf->Ln();
    }
}

// Limpiar buffer antes de salida del PDF
ob_end_clean();
$pdf->Output('D','Reporte_Pagos_'.nombreMes($mesSeleccionado).'.pdf');
exit();
