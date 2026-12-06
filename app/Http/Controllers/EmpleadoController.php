<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Empleado::with('user')->withCount('operaciones');

        if ($request->filled('buscar')) {
            $buscar =$request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('identidad', 'like', "%{$buscar}%")
                ->orWhere('cargo', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado',$request->estado);
        }

        $empleados =$query->orderBy('created_at', 'desc')->get();
        $empleados_count =$empleados->count();

        return view('cruds.empleados.index', compact('empleados', 'empleados_count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('empleados.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:3|max:150',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:100|confirmed',
            'identidad' => 'nullable|string|min:13|max:50|unique:empleados,identidad',
            'telefono' => 'required|string|min:8|max:30',
            'cargo' => 'required|string|min:3|max:100',
            'fecha_contratacion' => 'nullable|date|before_or_equal:today',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del empleado es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado en el sistema.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'identidad.min' => 'La identidad debe tener al menos 8 caracteres.',
            'identidad.unique' => 'Ya existe un empleado con este número de identidad.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.min' => 'El teléfono debe tener al menos 8 dígitos.',
            'cargo.required' => 'El cargo del empleado es obligatorio.',
            'fecha_contratacion.date' => 'La fecha de contratación no tiene un formato válido.',
            'fecha_contratacion.before_or_equal' => 'La fecha de contratación no puede ser una fecha futura.',
            'estado.required' => 'Debe seleccionar el estado del empleado.',
        ]);

        DB::transaction(function () use ($validated) {$user = User::create([
                'name' => $validated['nombre'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'empleado',
                'estado' => $validated['estado'],
            ]);

            Empleado::create([
                'user_id' => $user->id,
                'nombre' => $validated['nombre'],
                'identidad' => $validated['identidad'] ?? null,
                'telefono' => $validated['telefono'],
                'cargo' => $validated['cargo'],
                'fecha_contratacion' => $validated['fecha_contratacion'] ?? null,
                'estado' => $validated['estado'],
            ]);
        });

        return redirect()
            ->route('empleados.index')
            ->with('status', 'Empleado registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        $empleado->load(['user', 'operaciones.cliente']);

        return view('cruds.empleados.show', compact('empleado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
        return redirect()->route('empleados.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empleado $empleado)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:3|max:150',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($empleado->user_id)],
            'password' => 'nullable|string|min:8|max:100|confirmed',
            'identidad' => ['nullable', 'string', 'min:13', 'max:50', Rule::unique('empleados', 'identidad')->ignore($empleado->id)],
            'telefono' => 'required|string|min:8|max:30',
            'cargo' => 'required|string|min:3|max:100',
            'fecha_contratacion' => 'nullable|date|before_or_equal:today',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del empleado es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya pertenece a otro usuario.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'identidad.unique' => 'Ya existe otro empleado con este número de identidad.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'cargo.required' => 'El cargo es obligatorio.',
            'fecha_contratacion.before_or_equal' => 'La fecha de contratación no puede ser posterior al día de hoy.',
            'estado.required' => 'Debe seleccionar el estado del empleado.',
        ]);

        DB::transaction(function () use ($validated, $empleado) {$datos_user = [
                'name' => $validated['nombre'],
                'email' => $validated['email'],
                'estado' => $validated['estado'],
            ];

            if (!empty($validated['password'])) {
                $datos_user['password'] = Hash::make($validated['password']);
            }

            $empleado->user->update($datos_user);

            $empleado->update([
                'nombre' => $validated['nombre'],
                'identidad' => $validated['identidad'] ?? null,
                'telefono' => $validated['telefono'],
                'cargo' => $validated['cargo'],
                'fecha_contratacion' => $validated['fecha_contratacion'] ?? null,
                'estado' => $validated['estado'],
            ]);
        });

        return redirect()
            ->route('empleados.index')
            ->with('status', 'Empleado actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        DB::transaction(function () use ($empleado) {
            $empleado->user->update(['estado' => false]);$empleado->delete();
        });

        return redirect()
            ->route('empleados.index')
            ->with('status', 'Empleado eliminado correctamente.');
    }
}