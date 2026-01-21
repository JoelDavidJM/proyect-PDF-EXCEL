<?php

namespace App\Http\cars2\Application;

use Illuminate\Support\Facades\View;
use TCPDF;

class CarPdfApplication
{
    public function generate(array $cars): string
{
    $customPath = base_path('app/HTTP/Cars2/PDF-EXCEL');
    if(!in_array($customPath, View::getFinder()->getPaths())) {
        View::getFinder()->addLocation($customPath);
    }

    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

    // AJUSTA ESTOS MÁRGENES (izquierda, arriba, derecha)
    $pdf->setMargins(15, 8, 15, true); // Márgenes más equilibrados
    $pdf->setAutoPageBreak(true, 10);
    $pdf->SetFont('helvetica', '', 9);
    $pdf->AddPage();
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    $html = View::make('cars', ['cars' => $cars])->render();

    $pdf->writeHTML($html, true, false, true, false, '');
    $filename = 'oracion_laura_' . now()->format('Ymd_His') . '.pdf';
    $pdfOutput = storage_path("app/public/{$filename}");
    $pdf->Output($pdfOutput, 'F');

    return $pdfOutput;
}
}
