<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return response('Bienvenido al panel de ADMIN (solo rol admin)', 200);
    }

}
