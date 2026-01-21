<?php

namespace App\Http\cars\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\cars\Domains\WarrantyDomain;

class WarrantyController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Duration' => "required|string|max:30"
        ]);

        $warranty = WarrantyDomain::create($validated);

        return response()->json([
            'message' => 'Warranty successfully registered',
            'data' => $warranty
        ], 201);
    }
}
