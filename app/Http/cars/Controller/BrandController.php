<?php

namespace App\Http\cars\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\cars\Domains\BrandDomain;

class BrandController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Name' => "required|string|max:100"
        ]);

        $brand = BrandDomain::create($validated);

        return response()->json([
            'message' => 'Trademark successfully registered',
            'data' => $brand
        ], 201);
    }
}
