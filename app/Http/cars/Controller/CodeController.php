<?php

namespace App\Http\cars\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\cars\Domains\CodeDomain;

class CodeController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'CarCode' => "required|string|unique:code,CarCode",
            'CarBrandId' => "required|exists:brand,id",
            'PriceId' => "required|exists:price,id",
            'WarrantyId' => "required|exists:warranty,id"
        ]);

        $code = CodeDomain::create($validated);

        return response()->json([
            'message' => 'Code successfully registered',
            'data' => $code
        ], 201);
    }
}
