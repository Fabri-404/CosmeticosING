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
        $this->Cell(0, 10, "Reporte de Productos", 0, 1, 'C');
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, $this->convertxt("Página ") . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// Función para obtener los productos desde la base de datos
function obtenerEventos() {
    $db = conectarDB(); // Establecer la conexión con la base de datos
    $sql = "SELECT * FROM producto"; // Consulta para obtener todos los productos
    $result = mysqli_query($db, $sql); // Ejecutar la consulta

    // Comprobar si la consulta devolvió resultados
    if ($result) {
        $eventos = mysqli_fetch_all($result, MYSQLI_ASSOC); // Obtener los resultados como un array asociativo
        mysqli_free_result($result); // Liberar el resultado de la consulta
    } else {
        $eventos = []; // Si no hay resultados, retornar un array vacío
    }
    mysqli_close($db); // Cerrar la conexión a la base de datos
    return $eventos;
}

// Crear una nueva instancia del PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Cabecera de la tabla
$pdf->SetFont('Arial', 'B', 12);
$header = array($pdf->convertxt("ID"), $pdf->convertxt("Imagen"), $pdf->convertxt("Producto"), $pdf->convertxt("Categoría"), $pdf->convertxt("Fecha Lanzamiento"), $pdf->convertxt("Precio"));
$widths = array(10, 30, 50, 40, 30, 30);

for ($i = 0; $i < count($header); $i++) {
    $pdf->Cell($widths[$i], 7, $header[$i], 1);
}
$pdf->Ln();

// Obtener los eventos desde la base de datos
$eventos = obtenerEventos();

// Cuerpo de la tabla con los datos de la base de datos
$pdf->SetFont('Arial', '', 10);
if (!empty($eventos)) {
    foreach ($eventos as $evento) {
        // Guardar posición Y actual
        $yInicio = $pdf->GetY();
        
        // ID
        $pdf->Cell($widths[0], 20, $pdf->convertxt($evento['id']), 1);
        
        // Imagen
        $imagePath = '../evento/imagenes/' . $evento['imagen'];
        if (file_exists($imagePath)) {
            $pdf->Cell($widths[1], 20, '', 1); // Espacio para la imagen
            $pdf->Image($imagePath, $pdf->GetX() - $widths[1] + 2, $yInicio + 2, $widths[1] - 4, 16);
        } else {
            $pdf->Cell($widths[1], 20, 'Sin imagen', 1, 0, 'C');
        }
        
        // Resto de datos
        $pdf->Cell($widths[2], 20, $pdf->convertxt($evento['nombre_producto']), 1);
        $pdf->Cell($widths[3], 20, $pdf->convertxt($evento['categoria']), 1);
        $pdf->Cell($widths[4], 20, $pdf->convertxt($evento['fecha_lanzamiento']), 1);
        $pdf->Cell($widths[5], 20, $pdf->convertxt(number_format($evento['precio'], 2)), 1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(0, 10, 'No hay productos disponibles', 0, 1, 'C');
}

// Generar el archivo PDF
$pdf->Output();
?>
