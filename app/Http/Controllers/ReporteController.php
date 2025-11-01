<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index()
    {
        return response('Vista de REPORTES (requiere permiso: ver reportes)', 200);
    }
}
