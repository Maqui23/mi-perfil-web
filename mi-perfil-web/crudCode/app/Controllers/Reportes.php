<?php 
namespace App\Controllers;

use App\Models\CrudModel;
use FPDF; // Librería para PDF
use PhpOffice\PhpSpreadsheet\Spreadsheet; // Librería para Excel
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Reportes extends BaseController {

    // --- REPORTE PDF (Con Correo) ---
    public function pdf() {
        $Crud = new CrudModel();
        $datos = $Crud->listarNombres();

        $pdf = new FPDF('P', 'mm', 'Letter');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 12);
        
        $pdf->Cell(190, 5, "Reporte de Personas (CodeIgniter)", 0, 1, "C");
        $pdf->Ln(10);

        // Encabezados de la tabla (Ajustamos anchos para que quepa el correo)
        $pdf->Cell(10, 10, "ID", 1, 0, "C");
        $pdf->Cell(40, 10, "Nombre", 1, 0, "C");
        $pdf->Cell(40, 10, "Paterno", 1, 0, "C");
        $pdf->Cell(40, 10, "Materno", 1, 0, "C");
        $pdf->Cell(60, 10, "Correo", 1, 1, "C"); // Nuevo encabezado

        // Filas con los datos
        $pdf->SetFont('Arial', '', 10); // Bajamos un poco la letra para que entre el correo
        foreach ($datos as $fila) {
            $pdf->Cell(10, 10, $fila->id_nombre, 1, 0, "C");
            $pdf->Cell(40, 10, utf8_decode($fila->nombre), 1, 0, "L");
            $pdf->Cell(40, 10, utf8_decode($fila->paterno), 1, 0, "L");
            $pdf->Cell(40, 10, utf8_decode($fila->materno), 1, 0, "L");
            $pdf->Cell(60, 10, utf8_decode($fila->correo), 1, 1, "L"); // Nuevo dato
        }

        $this->response->setHeader('Content-Type', 'application/pdf');
        $pdf->Output('I', 'Reporte_Personas.pdf');
    }

    // --- REPORTE EXCEL (Con Correo) ---
    public function excel() {
        $Crud = new CrudModel();
        $datos = $Crud->listarNombres();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Encabezados
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nombre');
        $sheet->setCellValue('C1', 'Apellido Paterno');
        $sheet->setCellValue('D1', 'Apellido Materno');
        $sheet->setCellValue('E1', 'Correo Electrónico'); // Nuevo encabezado

        // Llenado de datos
        $fila = 2;
        foreach ($datos as $dato) {
            $sheet->setCellValue('A'.$fila, $dato->id_nombre);
            $sheet->setCellValue('B'.$fila, $dato->nombre);
            $sheet->setCellValue('C'.$fila, $dato->paterno);
            $sheet->setCellValue('D'.$fila, $dato->materno);
            $sheet->setCellValue('E'.$fila, $dato->correo); // Nuevo dato
            $fila++;
        }

        // Configuración para descargar el archivo
        $writer = new Xlsx($spreadsheet);
        $filename = 'Reporte_Personas.xlsx';

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="'. $filename .'"'); 
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    // --- REPORTE CSV (Con Correo) ---
    public function csv() {
        $Crud = new CrudModel();
        $datos = $Crud->listarNombres();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle("Reporte CSV");

        // Encabezados
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nombre');
        $sheet->setCellValue('C1', 'Paterno');
        $sheet->setCellValue('D1', 'Materno');
        $sheet->setCellValue('E1', 'Correo'); // Nuevo encabezado

        // Datos
        $fila = 2;
        foreach ($datos as $dato) {
            $sheet->setCellValue('A'.$fila, $dato->id_nombre);
            $sheet->setCellValue('B'.$fila, $dato->nombre);
            $sheet->setCellValue('C'.$fila, $dato->paterno);
            $sheet->setCellValue('D'.$fila, $dato->materno);
            $sheet->setCellValue('E'.$fila, $dato->correo); // Nuevo dato
            $fila++;
        }

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Csv');
        $filename = 'Reporte_Personas.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="'. $filename .'"'); 
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    // --- REPORTE GRÁFICO (Chart.js) ---
    public function grafico() {
        $Crud = new CrudModel();
        $datos = $Crud->listarNombres();
        
        $nombres = [];
        $valores = [];
        
        foreach($datos as $fila) {
            // Concatenamos nombre y apellido para la etiqueta del gráfico
            $nombres[] = $fila->nombre . " " . $fila->paterno;
            // Generamos un número aleatorio para simular datos (como "Asistencia" o "Nota")
            // ya que la tabla solo tiene textos.
            $valores[] = rand(10, 100); 
        }

        $data = [
            "nombres" => json_encode($nombres),
            "valores" => json_encode($valores)
        ];

        return view('grafico', $data);
    }

}