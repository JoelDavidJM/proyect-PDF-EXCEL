<?php

namespace App\Http\cars2\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\cars2\Application\CarPdfApplication;
use App\Http\cars2\Controller\CarExcel;

class EditCarController extends Controller
{
    public function init($var, Request $request)
    {
        $type = $var;
        $data = [];

        switch ($type) {
            case 'getByCarEdit':
            $rules = [
                'Format' => "required|in:PDF,EXCEL"
            ];

            $validator = Validator::make($request->all(), $rules);

            if($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = DB::table('code')
            ->join('brand', 'code.CarBrandId', '=', 'brand.Id')
            ->join('price', 'code.PriceId', '=', 'price.Id')
            ->join('warranty', 'code.WarrantyId', '=', 'warranty.Id')
            ->select(
                'code.CarCode',
                'brand.Name as BrandName',
                'price.Amount',
                'price.CurrencyCode',
                'warranty.Duration'
            )->get();

            if($request->Format === 'PDF') {
                $pdfApp = new CarPdfApplication();
                $path = $pdfApp->generate($data->toArray());
                return response()->file($path);
            }

            if($request->Format === 'EXCEL') {
                return Excel::download(new CarExcel($data), 'reports-car.xlsx');
            }

            return response()->json($data);
        }
        return response()->json([
            'error' => 'Invalid option'
        ], 400);
    }
}
