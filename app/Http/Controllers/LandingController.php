<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Paquete;

class LandingController extends Controller
{
    public function materiales()
    {
        $materiales = Material::where('estado', true)
            ->orderBy('categoria', 'asc')
            ->orderBy('precio_referencia', 'desc')
            ->get();

        return view('sitios.materiales', compact('materiales'));
    }

    public function paquetes()
    {
        $paquetes = Paquete::with(['materiales' => function ($query) {
                $query->where('estado', true);
            }])
            ->where('estado', true)
            ->orderBy('precio', 'asc')
            ->get();

        return view('sitios.paquetes.index', compact('paquetes'));
    }

    public function detallePaquete(Paquete $paquete)
    {
        if (!$paquete->estado) {
            abort(404);
        }

        $paquete->load(['materiales' => function ($query) {
            $query->where('estado', true);
        }]);

        return view('sitios.paquetes.detalle', compact('paquete'));
    }
}