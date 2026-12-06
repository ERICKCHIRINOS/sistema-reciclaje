<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Equipo::query();

        if ($request->filled('buscar')) {
            $buscar =$request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('codigo', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->where('categoria',$request->categoria);
        }

        if ($request->filled('estado')) {
            $query->where('estado',$request->estado);
        }

        $equipos = $query->orderBy('created_at', 'desc')->get();$equipos_count = $equipos->count();$equipos_disponibles_count = Equipo::where('estado', 'Activo')
            ->where('cantidad_disponible', '>', 0)
            ->count();
        $equipos_fuera_servicio_count = Equipo::where('estado', 'Fuera de servicio')->count();

        return view('cruds.equipos.index', compact(
            'equipos',
            'equipos_count',
            'equipos_disponibles_count',
            'equipos_fuera_servicio_count'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('equipos.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:3|max:150',
            'categoria' => 'required|string|min:3|max:100',
            'descripcion' => 'required|string|min:5|max:1000',
            'codigo' => 'required|string|min:3|max:100|unique:equipos,codigo',
            'cantidad_total' => 'required|integer|min:1',
            'cantidad_disponible' => 'required|integer|min:0|lte:cantidad_total',
            'fecha_adquisicion' => 'nullable|date|before_or_equal:today',
            'estado' => 'required|in:Activo,En mantenimiento,Fuera de servicio',
        ], [
            'nombre.required' => 'El nombre del equipo es obligatorio.',
            'categoria.required' => 'La categoría del equipo es obligatoria.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'codigo.required' => 'El código del equipo es obligatorio.',
            'codigo.unique' => 'Ya existe un equipo registrado con este código.',
            'cantidad_total.required' => 'La cantidad total es obligatoria.',
            'cantidad_total.integer' => 'La cantidad total debe ser un número entero.',
            'cantidad_total.min' => 'La cantidad total debe ser al menos 1.',
            'cantidad_disponible.required' => 'La cantidad disponible es obligatoria.',
            'cantidad_disponible.min' => 'La cantidad disponible no puede ser negativa.',
            'cantidad_disponible.lte' => 'La cantidad disponible no puede ser mayor que la cantidad total.',
            'fecha_adquisicion.date' => 'La fecha de adquisición no tiene un formato válido.',
            'fecha_adquisicion.before_or_equal' => 'La fecha de adquisición no puede ser una fecha futura.',
            'estado.required' => 'Debe seleccionar el estado del equipo.',
            'estado.in' => 'El estado debe ser Activo, En mantenimiento o Fuera de servicio.',
        ]);

        Equipo::create($validated);

        return redirect()
            ->route('equipos.index')
            ->with('status', 'Equipo registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipo $equipo)
    {
        return redirect()->route('equipos.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo)
    {
        return redirect()->route('equipos.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:3|max:150',
            'categoria' => 'required|string|min:3|max:100',
            'descripcion' => 'required|string|min:5|max:1000',
            'codigo' => ['required', 'string', 'min:3', 'max:100', Rule::unique('equipos', 'codigo')->ignore($equipo->id)],
            'cantidad_total' => 'required|integer|min:1',
            'cantidad_disponible' => 'required|integer|min:0|lte:cantidad_total',
            'fecha_adquisicion' => 'nullable|date|before_or_equal:today',
            'estado' => 'required|in:Activo,En mantenimiento,Fuera de servicio',
        ], [
            'nombre.required' => 'El nombre del equipo es obligatorio.',
            'categoria.required' => 'La categoría del equipo es obligatoria.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'codigo.required' => 'El código del equipo es obligatorio.',
            'codigo.unique' => 'Ya existe otro equipo registrado con este código.',
            'cantidad_total.min' => 'La cantidad total debe ser al menos 1.',
            'cantidad_disponible.lte' => 'La cantidad disponible no puede superar la cantidad total.',
            'fecha_adquisicion.before_or_equal' => 'La fecha de adquisición no puede ser una fecha futura.',
            'estado.in' => 'El estado debe ser Activo, En mantenimiento o Fuera de servicio.',
        ]);

        $equipo->update($validated);

        return redirect()
            ->route('equipos.index')
            ->with('status', 'Equipo actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()
            ->route('equipos.index')
            ->with('status', 'Equipo eliminado correctamente.');
    }
}