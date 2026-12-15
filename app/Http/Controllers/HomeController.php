<?php

namespace App\Http\Controllers;

use App\Models\Zona;
use App\Models\Sucursal;

class HomeController extends Controller
{
    public function index()
    {
        $totalZonas = Zona::count();
        $zonasActivas = Zona::where('activo', true)->count();

        $totalSucursales = Sucursal::count();
        $sucursalesActivas = Sucursal::where('activo', true)->count();

        return view('home', compact(
            'totalZonas',
            'zonasActivas',
            'totalSucursales',
            'sucursalesActivas'
        ));
    }
}
