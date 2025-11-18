<?php
// Incluir la librería FPDF y la configuración de la base de datos
require_once('fpdf/fpdf.php');  // Ruta relativa para FPDF
require_once('../../includes/config/database.php');  // Ruta relativa para el archivo de base de datos

// Clase PDF personalizada
class PDF extends FPDF
{
    function convertxt($p_txt)
    {
        return iconv('UTF-8', 'iso-8859-1', $p_txt);
    }

    function Header()
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, "Reporte de Servicios", 0, 1, 'C');
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, $this->convertxt("Página ") . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// Función para obtener los servicios desde la base de datos
function obtenerServicios() {
    $db = conectarDB(); // Establecer la conexión con la base de datos
    $sql = "SELECT id, servicio, precio, caracteristicas, detalle, img, codigo_producto FROM servicio_adicional"; // Consulta actualizada
    $result = mysqli_query($db, $sql); // Ejecutar la consulta

    // Comprobar si la consulta devolvió resultados
    if ($result) {
        $servicios = mysqli_fetch_all($result, MYSQLI_ASSOC); // Obtener los resultados como un array asociativo
        mysqli_free_result($result); // Liberar el resultado de la consulta
    } else {
        $servicios = []; // Si no hay resultados, retornar un array vacío
    }
    mysqli_close($db); // Cerrar la conexión a la base de datos
    return $servicios;
}

// Crear una nueva instancia del PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

// Obtener los servicios desde la base de datos
$servicios = obtenerServicios();

// Generar el reporte con el nuevo formato
if (!empty($servicios)) {
    foreach ($servicios as $servicio) {
        // Guardar posición Y actual
        $yInicio = $pdf->GetY();
        
        // Verificar si hay espacio suficiente en la página
        if ($yInicio > 240) {
            $pdf->AddPage();
            $yInicio = $pdf->GetY();
        }
        
        // Imagen del servicio
        $imagePath = '../servicios/imagenes/' . $servicio['img'];
        if (file_exists($imagePath) && !empty($servicio['img'])) {
            $pdf->Image($imagePath, 10, $yInicio, 40, 40);
        }
        
        // Información del servicio (al lado de la imagen)
        $pdf->SetX(55);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 6, "ID: " . $pdf->convertxt($servicio['id']), 0, 1);
        
        $pdf->SetX(55);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 6, $pdf->convertxt($servicio['servicio']), 0, 1);
        
        $pdf->SetX(55);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 6, "Codigo Producto: " . $pdf->convertxt($servicio['codigo_producto']), 0, 1);
        
        $pdf->SetX(55);
        $pdf->Cell(0, 6, "Precio: Bs " . number_format($servicio['precio'], 2), 0, 1);
        
        // Mover debajo de la imagen para características y detalles
        $pdf->SetY($yInicio + 45);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 6, "Caracteristicas:", 0, 1);
        $pdf->SetFont('Arial', '', 9);
        $pdf->MultiCell(0, 5, $pdf->convertxt($servicio['caracteristicas']), 0, 'L');
        
        $pdf->Ln(2);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 6, "Detalle:", 0, 1);
        $pdf->SetFont('Arial', '', 9);
        $pdf->MultiCell(0, 5, $pdf->convertxt($servicio['detalle']), 0, 'L');
        
        $pdf->Ln(5); // Espaciado entre servicios
        $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY()); // Línea separadora
        $pdf->Ln(5);
    }
} else {
    $pdf->Cell(0, 10, 'No hay servicios disponibles', 0, 1, 'C');
}

// Generar el archivo PDF
$pdf->Output();
?>
