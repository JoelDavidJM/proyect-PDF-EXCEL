<?php

namespace App\Http\cars2\Controller;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\View as FacadesView;


class CarExcel implements FromView
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $viewPaths = FacadesView::getFinder()->getPaths();
        $customPath = base_path('app/HTTP/Cars2/PDF-EXCEL');

        if (!in_array($customPath,$viewPaths)) {
            FacadesView::getFinder()->addLocation($customPath);
        }

        return view('cars-excel', [
            'cars' => $this->data
        ]);
    }

}
