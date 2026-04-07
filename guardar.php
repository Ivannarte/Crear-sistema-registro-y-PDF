<?php
require('fpdf.php'); // Asegurate de tener este archivo
$conn = new mysqli("localhost", "root", "", "registro_db");

if ($conn->connect_error){
    die("Error de conexion: " . $conn->connect_error);

}

// 2. recibir datos del formulario
$nombre   = $_POST['nombre'];
$apellido = $_POST['apellido'];
$edad     = $_POST['edad'];
$donde    = $_POST['donde'];
$curp     = $_POST['curp'];

// 3. Insertar en la BD
$sql = "INSERT INTO usuarios (nombre, apellido, edad, donde, curp) 
        VALUES ('$nombre', '$apellido', '$edad', '$donde', '$curp')";

if ($conn->query($sql) === TRUE) {


    // 4. Si se guardó, generamos el PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    
    $pdf->Cell(0, 10, 'Comprobante de Registro', 0, 1, 'C');
    $pdf->Ln(10);
    
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, "Nombre Completo: $nombre $apellido", 0, 1);
    $pdf->Cell(0, 10, "Edad: $edad", 0, 1);
    $pdf->Cell(0, 10, "Ubicacion: $donde", 0, 1);
    $pdf->Cell(0, 10, "CURP: $curp", 0, 1);
    
    $pdf->Output('D', 'Registro_'.$nombre.'.pdf'); // 'D' fuerza la descarga
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

