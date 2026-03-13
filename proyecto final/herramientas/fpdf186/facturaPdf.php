<?php
require_once '../../config/conexion.php';
require('fpdf.php');

if (!isset($_GET['id_pago'])) {
    die('No se especificó el pago.');
}

$id_pago = intval($_GET['id_pago']);

$conexion = obtenerConexion();

// Consultar datos para la factura PDF
$sql = "
SELECT 
    f.id_factura,
    f.fecha AS fecha_factura,
    p.metodo_pago,
    p.fecha AS fecha_pago,
    r.fecha_inicio,
    r.fecha_fin,
    r.monto_total,
    h.numero_habitacion,
    ho.nombre AS nombre_hotel,
    u.nombre,
    u.apellido_paterno,
    u.apellido_materno
FROM facturas f
INNER JOIN pagos p ON f.id_pago = p.id_pago
INNER JOIN reservas r ON p.id_reserva = r.id_reservas
INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
INNER JOIN hoteles ho ON h.id_hotel = ho.id_hotel
INNER JOIN usuarios u ON r.id_usuario = u.id_usuario
WHERE f.id_pago = ? AND f.activo = 1
LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_pago);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Factura no encontrada para este pago.");
}

$factura = $result->fetch_assoc();

class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        // Fondo azul para el header
        $this->SetFillColor(41, 128, 185);
        $this->Rect(0, 0, 210, 40, 'F');
        
        // Logo placeholder (puedes cambiar la ruta)
        // $this->Image('logo.png', 15, 8, 25);
        
        // Título principal
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 24);
        $this->SetXY(15, 12);
        $this->Cell(0, 10, 'FACTURA', 0, 1);
        
        // Subtítulo
        $this->SetFont('Arial', '', 12);
        $this->SetXY(15, 25);
        $this->Cell(0, 8, 'Comprobante de Reserva Hotelera', 0, 1);
        
        // Resetear color de texto
        $this->SetTextColor(0, 0, 0);
        $this->Ln(15);
    }

    // Pie de página
    function Footer()
    {
        // Línea decorativa
        $this->SetY(-25);
        $this->SetDrawColor(41, 128, 185);
        $this->SetLineWidth(0.5);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        
        // Texto del pie
        $this->SetY(-20);
        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(128, 128, 128);
        $this->Cell(0, 8, 'Gracias por elegir nuestros servicios', 0, 0, 'C');
        
        $this->SetY(-12);
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 8, 'Página ' . $this->PageNo() . ' de {nb}', 0, 0, 'C');
    }
    
    // Función para crear secciones con fondo
    function SeccionTitulo($titulo)
    {
        $this->SetFillColor(236, 240, 241);
        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor(52, 73, 94);
        $this->Cell(0, 12, $titulo, 0, 1, 'L', true);
        $this->Ln(3);
    }
    
    // Función para datos en dos columnas
    function DatosColumna($etiqueta, $valor, $x = null)
    {
        if ($x !== null) {
            $this->SetX($x);
        }
        
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(85, 85, 85);
        $this->Cell(40, 8, $etiqueta . ':', 0, 0);
        
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 8, $valor, 0, 1);
    }
    
    // Función para crear una caja con borde
    function CajaConBorde($x, $y, $w, $h, $titulo = '')
    {
        $this->SetDrawColor(189, 195, 199);
        $this->SetLineWidth(0.3);
        $this->Rect($x, $y, $w, $h);
        
        if ($titulo) {
            $this->SetFont('Arial', 'B', 11);
            $this->SetTextColor(52, 73, 94);
            $this->SetXY($x + 5, $y + 3);
            $this->Cell(0, 8, $titulo, 0, 1);
        }
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// INFORMACIÓN DE LA FACTURA
$pdf->SetXY(120, 50);
$pdf->CajaConBorde(120, 48, 70, 35);
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(41, 128, 185);
$pdf->Cell(0, 8, 'FACTURA N°', 0, 1, 'C');

$pdf->SetX(120);
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, str_pad($factura['id_factura'], 6, '0', STR_PAD_LEFT), 0, 1, 'C');

$pdf->SetX(120);
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(85, 85, 85);
$pdf->Cell(0, 8, 'Fecha: ' . date('d/m/Y', strtotime($factura['fecha_factura'])), 0, 1, 'C');

// DATOS DEL CLIENTE
$pdf->SetY(95);
$pdf->SeccionTitulo('DATOS DEL CLIENTE');

$cliente_completo = $factura['nombre'] . ' ' . $factura['apellido_paterno'] . ' ' . $factura['apellido_materno'];
$pdf->DatosColumna('Cliente', $cliente_completo);

// DETALLES DE LA RESERVA
$pdf->Ln(8);
$pdf->SeccionTitulo('DETALLES DE LA RESERVA');

$pdf->DatosColumna('Hotel', $factura['nombre_hotel']);
$pdf->DatosColumna('Habitación', 'N° ' . $factura['numero_habitacion']);

$fecha_estancia = date('d/m/Y', strtotime($factura['fecha_inicio'])) . ' - ' . date('d/m/Y', strtotime($factura['fecha_fin']));
$pdf->DatosColumna('Período', $fecha_estancia);

// INFORMACIÓN DEL PAGO
$pdf->Ln(8);
$pdf->SeccionTitulo('INFORMACIÓN DEL PAGO');

$pdf->DatosColumna('Método de pago', ucfirst($factura['metodo_pago']));
$pdf->DatosColumna('Fecha de pago', date('d/m/Y', strtotime($factura['fecha_pago'])));

// RESUMEN TOTAL
$pdf->Ln(15);
$pdf->CajaConBorde(15, $pdf->GetY(), 180, 25);

$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFillColor(39, 174, 96);
$pdf->Cell(180, 12, '', 0, 1, 'C', true);

$pdf->SetY($pdf->GetY() - 12);
$pdf->Cell(90, 12, 'TOTAL A PAGAR:', 0, 0, 'R');
$pdf->SetFont('Arial', 'B', 18);
$pdf->Cell(90, 12, '$' . number_format($factura['monto_total'], 2), 0, 1, 'L');

// Mensaje final
$pdf->Ln(15);
$pdf->SetFont('Arial', 'I', 11);
$pdf->SetTextColor(127, 140, 141);
$pdf->Cell(0, 8, 'Esta factura ha sido generada electrónicamente y es válida sin firma.', 0, 1, 'C');

$pdf->Output('I', 'Factura_' . str_pad($factura['id_factura'], 6, '0', STR_PAD_LEFT) . '.pdf');