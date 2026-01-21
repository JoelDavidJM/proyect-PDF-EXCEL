<?php

namespace App\Http\cars\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\cars\Domains\PriceDomain;

class PriceController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Amount' => "required|numeric",
            'CurrencyCode' => "required|string|max:10"
        ]);

        $price = PriceDomain::create($validated);

        return response()->json([
            'message' => 'Price successfully registered',
            'data' => $price
        ], 201);
    }
}
