<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Material::query();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('categoria')) {
            $query->where('categoria',$request->categoria);
        }

        if ($request->filled('estado')) {
            $query->where('estado',$request->estado);
        }

        $orden_precio =$request->get('orden_precio', 'desc');
        if (!in_array($orden_precio, ['asc', 'desc'])) {$orden_precio = 'desc';
        }

        $materiales =$query->orderBy('precio_referencia', $orden_precio)->get();$materiales_count = $materiales->count();$materiales_activos_count = Material::where('estado', true)->count();

        return view('cruds.materiales.index', compact(
            'materiales',
            'materiales_count',
            'materiales_activos_count'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('materiales.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:2|max:150',
            'categoria' => 'required|string|min:3|max:100',
            'descripcion' => 'required|string|min:5|max:1000',
            'unidad_medida' => 'required|in:kilogramo,unidad,tonelada',
            'precio_referencia' => 'required|numeric|min:0.01|max:99999999.99',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del material es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',
            'categoria.required' => 'La categoría del material es obligatoria.',
            'descripcion.required' => 'La descripción del material es obligatoria.',
            'descripcion.min' => 'La descripción debe tener al menos 5 caracteres.',
            'unidad_medida.required' => 'Debe seleccionar una unidad de medida.',
            'unidad_medida.in' => 'La unidad de medida solo puede ser kilogramo, unidad o tonelada.',
            'precio_referencia.required' => 'El precio de referencia es obligatorio.',
            'precio_referencia.numeric' => 'El precio de referencia debe ser un número válido.',
            'precio_referencia.min' => 'El precio de referencia debe ser mayor a 0.',
            'estado.required' => 'Debe seleccionar el estado del material.',
        ]);

        Material::create($validated);

        return redirect()
            ->route('materiales.index')
            ->with('status', 'Material registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Material $material)
    {
        return redirect()->route('materiales.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Material $material)
    {
        return redirect()->route('materiales.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Material $material)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:2|max:150',
            'categoria' => 'required|string|min:3|max:100',
            'descripcion' => 'required|string|min:5|max:1000',
            'unidad_medida' => 'required|in:kilogramo,unidad,tonelada',
            'precio_referencia' => 'required|numeric|min:0.01|max:99999999.99',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del material es obligatorio.',
            'categoria.required' => 'La categoría del material es obligatoria.',
            'descripcion.required' => 'La descripción del material es obligatoria.',
            'unidad_medida.required' => 'Debe seleccionar una unidad de medida.',
            'unidad_medida.in' => 'La unidad de medida solo puede ser kilogramo, unidad o tonelada.',
            'precio_referencia.required' => 'El precio de referencia es obligatorio.',
            'precio_referencia.numeric' => 'El precio de referencia debe ser un número válido.',
            'precio_referencia.min' => 'El precio de referencia debe ser mayor a 0.',
            'estado.required' => 'Debe seleccionar el estado del material.',
        ]);

        $material->update($validated);

        return redirect()
            ->route('materiales.index')
            ->with('status', 'Material actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Material $material)
    {
        $material->delete();

        return redirect()
            ->route('materiales.index')
            ->with('status', 'Material eliminado correctamente.');
    }
}