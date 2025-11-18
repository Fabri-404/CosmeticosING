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
        $this->Cell(0, 10, "Reporte de Carrito", 0, 1, 'C');
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, $this->convertxt("Página ") . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// Función para obtener los datos del carrito desde la base de datos
function obtenerCarrito() {
    $db = conectarDB(); // Establecer la conexión con la base de datos
    $sql = "SELECT c.id, u.nombre AS usuario, u.apellido AS apellido, e.nombre_producto AS producto, 
                   s.servicio AS servicio, c.cantidad, e.precio AS precio_producto, s.precio AS precio_servicio
            FROM carrito c
            JOIN cliente u ON c.id_cliente = u.id
            JOIN producto e ON c.id_producto = e.id
            LEFT JOIN servicio_adicional s ON c.id_servicio = s.id";
    $result = mysqli_query($db, $sql); // Ejecutar la consulta

    // Comprobar si la consulta devolvió resultados
    if ($result) {
        $carrito = mysqli_fetch_all($result, MYSQLI_ASSOC); // Obtener los resultados como un array asociativo
        mysqli_free_result($result); // Liberar el resultado de la consulta
    } else {
        $carrito = []; // Si no hay resultados, retornar un array vacío
    }
    mysqli_close($db); // Cerrar la conexión a la base de datos
    return $carrito;
}

// Crear una nueva instancia del PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Cabecera de la tabla
$pdf->SetFont('Arial', 'B', 10);
$header = array($pdf->convertxt("ID"), $pdf->convertxt("Cliente"), $pdf->convertxt("Producto"), $pdf->convertxt("Servicio"), $pdf->convertxt("Cant."), $pdf->convertxt("Subtotal"));
$widths = array(15, 45, 50, 45, 20, 25);

for ($i = 0; $i < count($header); $i++) {
    $pdf->Cell($widths[$i], 7, $header[$i], 1, 0, 'C');
}
$pdf->Ln();

// Obtener los datos del carrito desde la base de datos
$carrito = obtenerCarrito();

// Cuerpo de la tabla con los datos de la base de datos
$pdf->SetFont('Arial', '', 9);
$totalGeneral = 0;

if (!empty($carrito)) {
    foreach ($carrito as $item) {
        // Calcular subtotal
        $precioProducto = floatval($item['precio_producto']);
        $precioServicio = $item['precio_servicio'] ? floatval($item['precio_servicio']) : 0;
        $cantidad = intval($item['cantidad']);
        $subtotal = ($precioProducto + $precioServicio) * $cantidad;
        $totalGeneral += $subtotal;
        
        $pdf->Cell($widths[0], 6, $pdf->convertxt($item['id']), 1, 0, 'C');
        $pdf->Cell($widths[1], 6, $pdf->convertxt($item['usuario'] . ' ' . $item['apellido']), 1);
        $pdf->Cell($widths[2], 6, $pdf->convertxt($item['producto']), 1);
        $pdf->Cell($widths[3], 6, $pdf->convertxt($item['servicio'] ? $item['servicio'] : 'Ninguno'), 1);
        $pdf->Cell($widths[4], 6, $pdf->convertxt($cantidad), 1, 0, 'C');
        $pdf->Cell($widths[5], 6, $pdf->convertxt(number_format($subtotal, 2)), 1, 0, 'R');
        $pdf->Ln();
    }
    
    // Línea de total
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(array_sum($widths) - $widths[5], 8, $pdf->convertxt("TOTAL GENERAL:"), 1, 0, 'R');
    $pdf->Cell($widths[5], 8, $pdf->convertxt("Bs " . number_format($totalGeneral, 2)), 1, 0, 'R');
    
} else {
    $pdf->Cell(0, 10, 'No hay items en el carrito', 0, 1, 'C');
}

// Generar el archivo PDF
$pdf->Output();
?>
