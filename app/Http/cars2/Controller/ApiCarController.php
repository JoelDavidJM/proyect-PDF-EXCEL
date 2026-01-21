<?php

namespace App\Http\cars2\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiCarController extends Controller
{
    public function index()
    {
        return [];
    }

    public function show($var, Request $request)
    {
        $controllerShow = new CarController();
        return $controllerShow->init($var, $request);
    }

    public function edit($var, Request $request)
    {
        $controllerEdit = new EditCarController();
        return $controllerEdit->init($var, $request);
    }
}
