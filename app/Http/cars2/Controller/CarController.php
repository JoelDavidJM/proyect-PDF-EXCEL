<?php

namespace App\Http\cars2\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarController extends Controller
{
    public function init($var, Request $request)
    {
        $type = $var;
        $data = [];

        switch ($type) {
            case 'getByCar';
            $data = DB::table('code')
            ->join('brand', 'code.CarBrandId', '=', 'brand.Id')
            ->join('price', 'code.PriceId', '=', 'price.Id')
            ->join('warranty', 'code.WarrantyId', '=', 'warranty.Id')
            ->select(
                'code.CarCode',
                'brand.Name as BrandName',
                'price.Amount',
                'warranty.Duration'
            )->get();

            return response()->json($data);
        }
        return response()->json([
            'error' => 'Invalid option'
        ], 400);
    }
}
