<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Cliente::withCount('operaciones');

        if ($request->filled('buscar')) {
            $buscar =$request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('identidad', 'like', "%{$buscar}%")
                ->orWhere('nombre_empresa', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('tipo_cliente')) {
            $query->where('tipo_cliente',$request->tipo_cliente);
        }

        if ($request->filled('estado')) {
            $query->where('estado',$request->estado);
        }

        //Filtro obligatorio con whereHas()
        if ($request->boolean('con_operaciones')) {$query->whereHas('operaciones');
        }

        $clientes = $query->orderBy('created_at', 'desc')->get();$clientes_count = $clientes->count();$clientes_where_has_count = Cliente::whereHas('operaciones')->count();

        return view('cruds.clientes.index', compact(
            'clientes',
            'clientes_count',
            'clientes_where_has_count'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('clientes.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:3|max:150',
            'tipo_cliente' => 'required|in:Persona,Empresa',
            'identidad' => 'nullable|string|min:13|max:50|unique:clientes,identidad',
            'telefono' => 'required|string|min:8|max:30',
            'correo_electronico' => 'required|email|max:150',
            'direccion' => 'required|string|min:5|max:500',
            'nombre_empresa' => 'required_if:tipo_cliente,Empresa|nullable|string|min:2|max:150',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del cliente es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
            'tipo_cliente.required' => 'Debe seleccionar si el cliente es Persona o Empresa.',
            'tipo_cliente.in' => 'El tipo de cliente debe ser Persona o Empresa.',
            'identidad.min' => 'La identidad debe tener al menos 8 caracteres.',
            'identidad.unique' => 'Ya existe un cliente registrado con esta identidad.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.min' => 'El teléfono debe tener al menos 8 dígitos.',
            'correo_electronico.required' => 'El correo electrónico es obligatorio.',
            'correo_electronico.email' => 'Debe ingresar un correo electrónico válido.',
            'direccion.required' => 'La dirección es obligatoria.',
            'direccion.min' => 'La dirección debe tener al menos 5 caracteres.',
            'nombre_empresa.required_if' => 'El nombre de la empresa es obligatorio cuando el tipo de cliente es Empresa.',
            'estado.required' => 'Debe indicar el estado del cliente.',
        ]);

        Cliente::create($validated);

        return redirect()
            ->route('clientes.index')
            ->with('status', 'Cliente registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        $cliente->load(['operaciones' => function ($query) {$query->with(['paquete', 'pagos'])->orderBy('fecha_solicitud', 'desc');
        }]);

        return view('cruds.clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        return redirect()->route('clientes.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        $validated =$request->validate([
            'nombre' => 'required|string|min:3|max:150',
            'tipo_cliente' => 'required|in:Persona,Empresa',
            'identidad' => ['nullable', 'string', 'min:13', 'max:50', Rule::unique('clientes', 'identidad')->ignore($cliente->id)],
            'telefono' => 'required|string|min:8|max:30',
            'correo_electronico' => 'required|email|max:150',
            'direccion' => 'required|string|min:5|max:500',
            'nombre_empresa' => 'required_if:tipo_cliente,Empresa|nullable|string|min:2|max:150',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del cliente es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'tipo_cliente.required' => 'Debe seleccionar si el cliente es Persona o Empresa.',
            'tipo_cliente.in' => 'El tipo de cliente debe ser Persona o Empresa.',
            'identidad.unique' => 'Ya existe otro cliente con esta identidad.',
            'identidad.min' => 'La identidad debe tener al menos 13 caracteres.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'correo_electronico.required' => 'El correo electrónico es obligatorio.',
            'correo_electronico.email' => 'Debe ingresar un correo electrónico válido.',
            'direccion.required' => 'La dirección es obligatoria.',
            'nombre_empresa.required_if' => 'El nombre de la empresa es obligatorio cuando el tipo de cliente es Empresa.',
            'estado.required' => 'Debe indicar el estado del cliente.',
        ]);

        $cliente->update($validated);

        return redirect()
            ->route('clientes.index')
            ->with('status', 'Cliente actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('status', 'Cliente eliminado correctamente.');
    }
}