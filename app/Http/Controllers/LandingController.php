<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Paquete;

class LandingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materiales_activos = Material::where('estado', true)
            ->orderBy('categoria', 'asc')
            ->orderBy('precio_referencia', 'desc')
            ->get();

        $paquetes_activos = Paquete::with(['materiales' => function ($query) {$query->where('estado', true);
            }])
            ->where('estado', true)
            ->orderBy('precio', 'asc')
            ->get();

        return view('landing', compact('materiales_activos', 'paquetes_activos'));
    }
}