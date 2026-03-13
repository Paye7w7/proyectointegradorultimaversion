<?php
ob_start();

// Aumentar memoria para manejar la imagen grande
ini_set('memory_limit', '1024M');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../controllers/reservasAdmin.php';
require_once '../../herramientas/fpdf186/fpdf.php';

$tipo_cambio = 6.96;

// Función para obtener nombre del mes en español
function nombreMes(int $num): string {
    $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
              'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    return $meses[$num - 1] ?? '';
}

// Obtener mes seleccionado por GET o mes actual
$mesSeleccionado = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('n');

// Filtrar reservas por mes
function filtrarReservasPorMes(array $reservas, int $mes): array {
    return array_filter($reservas, function($reserva) use ($mes) {
        $inicioMes = (int)date('n', strtotime($reserva['fecha_inicio']));
        $finMes = (int)date('n', strtotime($reserva['fecha_fin']));
        return $inicioMes === $mes || $finMes === $mes;
    });
}

$reservasFiltradas = filtrarReservasPorMes($reservas, $mesSeleccionado);

// Clase personalizada para PDF con fondo a toda página
class PDF extends FPDF {
    private $titulo;
    private $background_path = '../../img/logo/vertical.png';
    private $has_background = false;

    public function __construct($titulo, $orientation = 'P') {
        parent::__construct($orientation, 'mm', 'A4');
        $this->titulo = $titulo;
        $this->has_background = @file_exists($this->background_path);
    }

    // Sobreescribir AddPage para mostrar fondo en todas las páginas
    function AddPage($orientation = '', $size = '', $rotation = 0) {
        parent::AddPage($orientation, $size, $rotation);
        if ($this->has_background) {
            // Imagen de fondo cubriendo toda la hoja (A4 210x297 mm)
            $this->Image($this->background_path, 0, 0, 210, 297);
        }
    }

    // UTF-8 compatible Cell
    function Cell($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '') {
        if (function_exists('iconv')) {
            $txt_converted = @iconv('UTF-8', 'windows-1252//TRANSLIT', $txt);
            if ($txt_converted !== false) $txt = $txt_converted;
        }
        parent::Cell($w, $h, $txt, $border, $ln, $align, $fill, $link);
    }

    // UTF-8 compatible MultiCell
    function MultiCell($w, $h, $txt, $border = 0, $align = 'J', $fill = false) {
        if (function_exists('iconv')) {
            $txt_converted = @iconv('UTF-8', 'windows-1252//TRANSLIT', $txt);
            if ($txt_converted !== false) $txt = $txt_converted;
        }
        parent::MultiCell($w, $h, $txt, $border, $align, $fill);
    }

    // Header con título encima de la imagen
    function Header() {
        if ($this->has_background) {
            // Imagen de fondo
            $this->Image($this->background_path, 0, 0, 210, 297);
        }

        if ($this->PageNo() == 1) {
            $this->SetFont('Arial', 'B', 18);
            $this->SetTextColor(89, 25, 2);
            $this->SetXY(10, 25);
            $this->Cell(190, 10, 'SISTEMA DE HOTELES', 0, 1, 'C');

            $this->SetFont('Arial', 'B', 16);
            $this->SetTextColor(217, 111, 50);
            $this->Cell(190, 8, $this->titulo, 0, 1, 'C');

            $this->SetFont('Arial', '', 10);
            $this->SetTextColor(0, 0, 0);
            $this->Cell(190, 6, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'C');

            $this->SetLineWidth(0.5);
            $this->SetDrawColor(242, 207, 29);
            $this->Line(20, $this->GetY() + 5, 190, $this->GetY() + 5);
            $this->Ln(15);
        } else {
            $this->SetFont('Arial', 'B', 10);
            $this->SetTextColor(89, 25, 2);
            $this->Cell(0, 10, 'Reporte de Reservas - Continuación', 0, 1, 'C');
            $this->Ln(5);
        }
    }

    // Footer
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(89, 25, 2);
        $this->Cell(0, 10, 'Página ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// Crear PDF
$titulo = 'REPORTE DE RESERVAS - ' . strtoupper(nombreMes($mesSeleccionado)) . ' ' . date('Y');
$pdf = new PDF($titulo, 'P');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);

// Calcular totales
$total_usd = $total_bs = $total_reservas_realizadas = $total_reservas_canceladas = 0;
foreach ($reservasFiltradas as $res) {
    $total_usd += $res['monto_total'];
    $total_bs += $res['monto_total'] * $tipo_cambio;
    if ($res['estado'] == 'realizada') $total_reservas_realizadas++;
    else $total_reservas_canceladas++;
}

// Sección de resumen
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(242, 207, 29);
$pdf->SetTextColor(89, 25, 2);
$pdf->Cell(190, 8, 'RESUMEN ESTADÍSTICO', 0, 1, 'C', true);
$pdf->Ln(3);

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFillColor(255, 248, 231);

$items = [
    'Total de reservas:' => count($reservasFiltradas),
    'Reservas realizadas:' => $total_reservas_realizadas,
    'Reservas canceladas:' => $total_reservas_canceladas,
    'Ganancias totales (USD):' => '$' . number_format($total_usd, 2),
    'Ganancias totales (BOB):' => 'Bs. ' . number_format($total_bs, 2)
];

foreach ($items as $label => $value) {
    $pdf->Cell(95, 6, $label, 1, 0, 'L', true);
    $pdf->Cell(95, 6, $value, 1, 1, 'R', true);
}

$pdf->Ln(10);

// Tabla de detalle de reservas
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(217, 111, 50);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(190, 8, 'DETALLE DE RESERVAS', 0, 1, 'C', true);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 8);
$pdf->SetFillColor(242, 140, 15);
$pdf->SetTextColor(255, 255, 255);

$widths = [40, 18, 22, 22, 15, 25, 25, 18];
$headers = ['Hotel', 'Nº Hab.', 'Fecha Inicio', 'Fecha Fin', 'Días', 'USD', 'BOB', 'Estado'];
foreach ($headers as $i => $header) $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', true);
$pdf->Ln();

$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(0, 0, 0);

if (empty($reservasFiltradas)) {
    $pdf->SetFillColor(255, 248, 231);
    $pdf->Cell(array_sum($widths), 12, 'No se encontraron reservas para este mes.', 1, 1, 'C', true);
} else {
    $row_count = 0;
    $fill = false;
    foreach ($reservasFiltradas as $res) {
        if ($row_count > 0 && $row_count % 25 == 0) $pdf->AddPage(); // Cada nueva página tendrá fondo

        $fill = !$fill;
        $pdf->SetFillColor($fill ? 255 : 255, $fill ? 248 : 255, $fill ? 231 : 255);
        $dias = (new DateTime($res['fecha_inicio']))->diff(new DateTime($res['fecha_fin']))->days;

        $hotel_nombre = strlen($res['nombre_hotel']) > 25 ? substr($res['nombre_hotel'], 0, 22) . '...' : $res['nombre_hotel'];
        $pdf->Cell($widths[0], 6, $hotel_nombre, 1, 0, 'L', true);
        $pdf->Cell($widths[1], 6, $res['numero_habitacion'], 1, 0, 'C', true);
        $pdf->Cell($widths[2], 6, date('d/m/y', strtotime($res['fecha_inicio'])), 1, 0, 'C', true);
        $pdf->Cell($widths[3], 6, date('d/m/y', strtotime($res['fecha_fin'])), 1, 0, 'C', true);
        $pdf->Cell($widths[4], 6, $dias, 1, 0, 'C', true);
        $pdf->Cell($widths[5], 6, '$' . number_format($res['monto_total'], 2), 1, 0, 'R', true);
        $pdf->Cell($widths[6], 6, 'Bs.' . number_format($res['monto_total'] * $tipo_cambio, 2), 1, 0, 'R', true);

        if ($res['estado'] == 'realizada') $pdf->SetFillColor(40, 167, 69);
        else $pdf->SetFillColor(220, 53, 69);
        $pdf->SetTextColor(255, 255, 255);
        $estado_text = $res['estado'] == 'realizada' ? 'Realizada' : 'Cancelada';
        if (strlen($estado_text) > 8) $estado_text = $res['estado'] == 'realizada' ? 'Realiz.' : 'Cancel.';
        $pdf->Cell($widths[7], 6, $estado_text, 1, 0, 'C', true);
        $pdf->SetTextColor(0, 0, 0);

        $pdf->Ln();
        $row_count++;
    }
}

// Totales finales
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(89, 25, 2);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(140, 8, 'TOTAL GENERAL', 1, 0, 'C', true);
$pdf->Cell(25, 8, '$' . number_format($total_usd, 2), 1, 0, 'R', true);
$pdf->Cell(25, 8, 'Bs.' . number_format($total_bs, 2), 1, 1, 'R', true);

$pdf->SetFont('Arial', 'I', 8);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, 'Tipo de cambio: 1 USD = ' . $tipo_cambio . ' BOB (Bolivianos)', 0, 1, 'R');

// Pie informativo
$pdf->Ln(5);
$pdf->SetDrawColor(217, 111, 50);
$pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(89, 25, 2);
$pdf->MultiCell(190, 4, 
    "Información del Reporte:\n" .
    "• Este reporte incluye todas las reservas del mes de " . nombreMes($mesSeleccionado) . ".\n" .
    "• Los montos en Bolivianos se calculan con tipo de cambio oficial.\n" .
    "• Días: Duración de la estadía en noches.\n" .
    "• Estados: Realizada, Cancelada.\n" .
    "• Reporte generado automáticamente por el Sistema de Gestión Hotelera."
);

// Limpiar buffers y generar PDF
ob_clean();
$pdf->Output('D', 'Reporte_Reservas_' . nombreMes($mesSeleccionado) . '_' . date('Y_m_d') . '.pdf');

unset($pdf);
unset($reservasFiltradas);
exit();
