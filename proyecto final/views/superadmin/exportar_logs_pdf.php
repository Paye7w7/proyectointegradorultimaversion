<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 3) {
    header("Location: ../../auth/login.php");
    exit();
}

require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../herramientas/fpdf186/fpdf.php';

$conexion = obtenerConexion();

$fecha_inicio = $_GET['fecha_inicio'] ?? null;
$fecha_fin = $_GET['fecha_fin'] ?? null;

if (!$fecha_inicio || !$fecha_fin) {
    die("Debe seleccionar un rango de fechas.");
}

$fecha_inicio_sql = $fecha_inicio . " 00:00:00";
$fecha_fin_sql = $fecha_fin . " 23:59:59";

/* ===============================
   CONSULTA CON JOIN PARA NOMBRE
================================= */

$stmt = $conexion->prepare("
    SELECT l.*, 
           CONCAT(u.nombre, ' ', u.apellido_paterno) AS nombre_completo
    FROM logs l
    LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario
    WHERE l.fecha BETWEEN ? AND ?
    ORDER BY l.fecha DESC
");

$stmt->bind_param("ss", $fecha_inicio_sql, $fecha_fin_sql);
$stmt->execute();
$result = $stmt->get_result();

$logs = [];
while ($row = $result->fetch_assoc()) {
    $logs[] = $row;
}

$conexion->close();

/* ===============================
   CALCULAR ESTADÍSTICAS
================================= */

$total_logs = count($logs);
$total_crear = 0;
$total_editar = 0;
$total_eliminar = 0;

foreach ($logs as $log) {
    switch (strtolower($log['accion'])) {
        case 'crear': $total_crear++; break;
        case 'editar': $total_editar++; break;
        case 'eliminar': $total_eliminar++; break;
    }
}

/* ===============================
   CLASE PDF PERSONALIZADA
================================= */

class PDF extends FPDF {

    function Header() {
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'REPORTE DE AUDITORIA - LOGS DEL SISTEMA',0,1,'C');

        $this->SetFont('Arial','',11);
        $this->Cell(0,6,'Generado el: '.date('d/m/Y H:i:s'),0,1,'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Pagina '.$this->PageNo().'/{nb}',0,0,'C');
    }

    function TableHeader() {
        $this->SetFillColor(89, 25, 2);
        $this->SetTextColor(255);
        $this->SetFont('Arial','B',8);

        $this->Cell(10,8,'ID',1,0,'C',true);
        $this->Cell(30,8,'Usuario',1,0,'C',true);
        $this->Cell(25,8,'Tabla',1,0,'C',true);
        $this->Cell(18,8,'ID Reg.',1,0,'C',true);
        $this->Cell(20,8,'Accion',1,0,'C',true);
        $this->Cell(55,8,'Detalle',1,0,'C',true);
        $this->Cell(30,8,'Fecha',1,0,'C',true);
        $this->Cell(25,8,'IP',1,0,'C',true);
        $this->Cell(45,8,'Navegador',1,1,'C',true);

        $this->SetTextColor(0);
        $this->SetFont('Arial','',7);
    }
}

/* ===============================
   CREAR PDF
================================= */

$pdf = new PDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 20);
$pdf->AddPage();

/* ===============================
   MOSTRAR RANGO
================================= */

$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,6,"Rango: $fecha_inicio a $fecha_fin",0,1);
$pdf->Ln(3);

/* ===============================
   RESUMEN ESTADÍSTICO
================================= */

$pdf->SetFont('Arial','B',10);
$pdf->Cell(0,6,'Resumen Estadistico:',0,1);

$pdf->SetFont('Arial','',9);
$pdf->Cell(50,6,"Total Logs: $total_logs",0,0);
$pdf->Cell(50,6,"Crear: $total_crear",0,0);
$pdf->Cell(50,6,"Editar: $total_editar",0,0);
$pdf->Cell(50,6,"Eliminar: $total_eliminar",0,1);

$pdf->Ln(5);

/* ===============================
   TABLA
================================= */

$pdf->TableHeader();

foreach ($logs as $log) {

    if ($pdf->GetY() > 180) {
        $pdf->AddPage();
        $pdf->TableHeader();
    }

    $pdf->Cell(10,6,$log['id_log'],1);

    // Mostrar nombre en vez de ID
    $nombre_usuario = $log['nombre_completo'] ?? 'Usuario eliminado';
    $pdf->Cell(30,6,utf8_decode($nombre_usuario),1);

    $pdf->Cell(25,6,utf8_decode($log['tabla_afectada']),1);
    $pdf->Cell(18,6,$log['id_registro_afectado'],1);
    $pdf->Cell(20,6,utf8_decode($log['accion']),1);

    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->MultiCell(55,6,utf8_decode($log['detalle']),1);
    $pdf->SetXY($x+55, $y);

    $pdf->Cell(30,6,date('d/m/Y H:i:s', strtotime($log['fecha'])),1);
    $pdf->Cell(25,6,$log['ip_usuario'],1);

    $pdf->MultiCell(45,6,utf8_decode($log['navegador_usuario']),1);
}

/* ===============================
   DESCARGA DIRECTA
================================= */

$nombre_archivo = "Reporte_Logs_" . $fecha_inicio . "_a_" . $fecha_fin . "_" . date("Ymd_His") . ".pdf";

$pdf->Output('D', $nombre_archivo);
exit;