<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Paquete;
use Illuminate\Http\Request;

class PaqueteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Paquete::with('materiales');

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('estado')) {
            $query->where('estado',$request->estado);
        }

        $paquetes = $query->orderBy('precio', 'asc')->get();$paquetes_count = $paquetes->count();$materiales_disponibles = Material::where('estado', true)->orderBy('nombre', 'asc')->get();

        return view('cruds.paquetes.index', compact(
            'paquetes',
            'paquetes_count',
            'materiales_disponibles'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('paquetes.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:3|max:150',
            'descripcion' => 'required|string|min:5|max:1000',
            'precio' => 'required|numeric|min:0.01|max:99999999.99',
            'duracion' => 'required|string|min:3|max:100',
            'estado' => 'required|boolean',
            'materiales' => 'required|array|min:1',
            'materiales.*' => 'exists:materiales,id',
        ], [
            'nombre.required' => 'El nombre del paquete es obligatorio.',
            'descripcion.required' => 'La descripción del paquete es obligatoria.',
            'precio.required' => 'El precio del paquete es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'precio.min' => 'El precio del paquete debe ser mayor a 0.',
            'duracion.required' => 'La duración del paquete es obligatoria (ej. Mensual, Semanal).',
            'estado.required' => 'Debe seleccionar el estado del paquete.',
            'materiales.required' => 'Debe asociar al menos un material al paquete.',
            'materiales.min' => 'Debe seleccionar al menos un material.',
            'materiales.*.exists' => 'Uno de los materiales seleccionados no existe.',
            'descripcion.min' => 'La descripción del paquete debe tener al menos 5 caracteres.',
            'descripcion.max' => 'La descripción del paquete no puede exceder los 1000 caracteres.',
            'nombre.min' => 'El nombre del paquete debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre del paquete no puede exceder los 150 caracteres.',
            'duracion.min' => 'La duración del paquete debe tener al menos 3 caracteres.',
            'duracion.max' => 'La duración del paquete no puede exceder los 100 caracteres.',
        ]);

        $paquete = Paquete::create([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'],
            'precio' => $validated['precio'],
            'duracion' => $validated['duracion'],
            'estado' => $validated['estado'],
        ]);

        $paquete->materiales()->sync($validated['materiales']);

        return redirect()
            ->route('paquetes.index')
            ->with('status', 'Paquete comercial registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Paquete $paquete)
    {
        return redirect()->route('paquetes.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Paquete $paquete)
    {
        return redirect()->route('paquetes.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Paquete $paquete)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:3|max:150',
            'descripcion' => 'required|string|min:5|max:1000',
            'precio' => 'required|numeric|min:0.01|max:99999999.99',
            'duracion' => 'required|string|min:3|max:100',
            'estado' => 'required|boolean',
            'materiales' => 'required|array|min:1',
            'materiales.*' => 'exists:materiales,id',
        ], [
            'nombre.required' => 'El nombre del paquete es obligatorio.',
            'descripcion.required' => 'La descripción del paquete es obligatoria.',
            'descripcion.min' => 'La descripción del paquete debe tener al menos 5 caracteres.',
            'descripcion.max' => 'La descripción del paquete no puede exceder los 1000 caracteres.',
            'precio.required' => 'El precio del paquete es obligatorio.',
            'precio.min' => 'El precio del paquete debe ser mayor a 0.',
            'duracion.required' => 'La duración del paquete es obligatoria.',
            'duracion.min' => 'La duración del paquete debe tener al menos 3 caracteres.',
            'duracion.max' => 'La duración del paquete no puede exceder los 100 caracteres.',
            'materiales.required' => 'Debe asociar al menos un material al paquete.',
            'materiales.*.exists' => 'Uno de los materiales seleccionados no existe.',
        ]);

        $paquete->update([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'],
            'precio' => $validated['precio'],
            'duracion' => $validated['duracion'],
            'estado' => $validated['estado'],
        ]);

        $paquete->materiales()->sync($validated['materiales']);

        return redirect()
            ->route('paquetes.index')
            ->with('status', 'Paquete comercial actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paquete $paquete)
    {
        $paquete->delete();

        return redirect()
            ->route('paquetes.index')
            ->with('status', 'Paquete comercial eliminado correctamente.');
    }
}