<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Material;
use App\Models\Operacion;
use App\Models\Paquete;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OperacionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Operacion::with(['cliente', 'paquete', 'empleado', 'materiales', 'pagos']);

        if ($user->esCliente()) {
            $cliente_id = optional($user->cliente)->id;
            $query->where('cliente_id', $cliente_id ?? 0);
        } elseif ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        if ($request->filled('fecha_exacta')) {
            $query->whereDate('fecha_solicitud', $request->fecha_exacta);
        }

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha_solicitud', [$request->fecha_inicio, $request->fecha_fin]);
        }

        if ($request->filled('estados') && is_array($request->estados)) {
            $query->whereIn('estado', $request->estados);
        }

        if ($request->boolean('excluir_canceladas')) {
            $query->whereNotIn('estado', ['Cancelada']);
        }

        $operaciones = $query->orderBy('fecha_solicitud', 'desc')->orderBy('id', 'desc')->get();
        $operaciones_count = $operaciones->count();
        $operaciones_not_in_count = Operacion::whereNotIn('estado', ['Cancelada'])->count();

        $clientes_disponibles = $user->esCliente()
            ? collect()
            : Cliente::where('estado', true)->orderBy('nombre', 'asc')->get();
        $paquetes_disponibles = Paquete::where('estado', true)->orderBy('nombre', 'asc')->get();
        $materiales_disponibles = Material::where('estado', true)->orderBy('nombre', 'asc')->get();

        return view('cruds.operaciones.index', compact(
            'operaciones',
            'operaciones_count',
            'operaciones_not_in_count',
            'clientes_disponibles',
            'paquetes_disponibles',
            'materiales_disponibles'
        ));
    }

    public function create()
    {
        return redirect()->route('operaciones.index');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $es_cliente = $user->esCliente();

        $validated = $request->validate([
            'cliente_id' => $es_cliente ? 'nullable' : 'required|exists:clientes,id',
            'paquete_id' => 'nullable|exists:paquetes,id',
            'fecha_solicitud' => $es_cliente ? 'nullable|date' : 'required|date|before_or_equal:today',
            'fecha_recoleccion' => $es_cliente
                ? 'nullable|date|after_or_equal:today'
                : 'nullable|date|after_or_equal:fecha_solicitud',
            'ubicacion' => 'required|string|min:5|max:500',
            'tipo_operacion' => 'required|in:Recolección,Clasificación,Transporte,Procesamiento,Gestión integral',
            'descripcion' => 'required|string|min:5|max:1000',
            'estado' => $es_cliente ? 'nullable' : 'required|in:Pendiente,Programada,En proceso,Finalizada,Cancelada',
            'observaciones' => 'nullable|string|max:1000',
            'materiales' => 'nullable|array',
            'materiales.*.material_id' => 'required_with:materiales|exists:materiales,id',
            'materiales.*.cantidad_kg' => 'required_with:materiales|numeric|min:0.1',
        ], [
            'cliente_id.required' => 'Debe seleccionar un cliente.',
            'cliente_id.exists' => 'El cliente seleccionado no existe.',
            'paquete_id.exists' => 'El paquete comercial seleccionado no existe.',
            'fecha_solicitud.required' => 'La fecha de solicitud es obligatoria.',
            'fecha_solicitud.before_or_equal' => 'La fecha de solicitud no puede ser una fecha futura.',
            'fecha_recoleccion.date' => 'La fecha de recolección no tiene un formato válido.',
            'fecha_recoleccion.after_or_equal' => 'La fecha de recolección debe ser igual o posterior a la fecha de solicitud (o al día de hoy).',
            'ubicacion.required' => 'La ubicación de recolección es obligatoria.',
            'tipo_operacion.required' => 'Debe seleccionar el tipo de operación.',
            'tipo_operacion.in' => 'El tipo de operación seleccionado no es válido.',
            'descripcion.required' => 'Debe describir la operación o los materiales a recolectar.',
            'estado.required' => 'Debe seleccionar el estado de la operación.',
            'materiales.*.material_id.exists' => 'Uno de los materiales seleccionados no existe.',
            'materiales.*.cantidad_kg.min' => 'La cantidad en kilogramos debe ser mayor a 0.',
                        'ubicacion.min' => 'La ubicacion debe tener al menos 5 caracteres.',
            'ubicacion.max' => 'La ubicacion no puede exceder los 500 caracteres.',
            'descripcion.min' => 'La descripción debe tener al menos 5 caracteres.',
            'descripcion.max' => 'La descripción no puede exceder los 1000 caracteres.',
            'observaciones.max' => 'Las observaciones no pueden exceder los 1000'
        ]);

        if (!$es_cliente && empty($validated['paquete_id']) && empty($validated['materiales'])) {
            return back()
                ->withErrors(['paquete_id' => 'Debe seleccionar un paquete comercial o agregar al menos un material.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $user, $es_cliente) {
                    if ($es_cliente) {
                $cliente = $user->cliente;

                //Si el usuario no tiene perfil en clientes, lo creamos automáticamente
                if (!$cliente) {
                    $cliente = Cliente::create([
                        'user_id' => $user->id,
                        'nombre' => $user->name,
                        'tipo_cliente' => 'Persona',
                        'telefono' => 'Pendiente',
                        'correo_electronico' => $user->email,
                        'direccion' => $validated['ubicacion'],
                        'estado' => true,
                    ]);
                }

                $cliente_id = $cliente->id;
            } else {
                $cliente_id = $validated['cliente_id'];
            }
        $empleado_id = $user->esEmpleado() ? optional($user->empleado)->id : null;

            $ultimo_id = (Operacion::withTrashed()->max('id') ?? 0) + 1;
            $numero_operacion = 'OP-' . now()->format('Y') . '-' . str_pad($ultimo_id, 4, '0', STR_PAD_LEFT);

            $presupuesto_total = 0;
            if (!empty($validated['paquete_id'])) {
                $paquete = Paquete::find($validated['paquete_id']);
                $presupuesto_total += (float) $paquete->precio;
            }

            $operacion = Operacion::create([
                'cliente_id' => $cliente_id,
                'paquete_id' => $validated['paquete_id'] ?? null,
                'empleado_id' => $empleado_id,
                'numero_operacion' => $numero_operacion,
                'fecha_solicitud' => $es_cliente ? now()->toDateString() : $validated['fecha_solicitud'],
                'fecha_recoleccion' => $validated['fecha_recoleccion'] ?? null,
                'ubicacion' => $validated['ubicacion'],
                'tipo_operacion' => $validated['tipo_operacion'],
                'descripcion' => $validated['descripcion'],
                'presupuesto_total' => $presupuesto_total,
                'estado' => $es_cliente ? 'Pendiente' : $validated['estado'],
                'observaciones' => $validated['observaciones'] ?? null,
            ]);

            if (!empty($validated['materiales'])) {
                $sync_data = [];
                foreach ($validated['materiales'] as $item) {
                    $material = Material::findOrFail($item['material_id']);
                    $cantidad = (float) $item['cantidad_kg'];
                    $precio_unitario = (float) $material->precio_referencia;
                    $subtotal = round($cantidad * $precio_unitario, 2);

                    $sync_data[$material->id] = [
                        'cantidad_kg' => $cantidad,
                        'precio_unitario' => $precio_unitario,
                        'subtotal' => $subtotal,
                    ];
                    $presupuesto_total += $subtotal;
                }

                $operacion->materiales()->sync($sync_data);
                $operacion->update(['presupuesto_total' => $presupuesto_total]);
            }
        });

        return redirect()
            ->route('operaciones.index')
            ->with('status', 'Operación de reciclaje registrada correctamente.');
    }

    public function show(Operacion $operacion)
    {
        $user = Auth::user();
        if ($user->esCliente() && $operacion->cliente_id !== optional($user->cliente)->id) {
            abort(403, 'No tiene permiso para ver esta operación.');
        }

        $operacion->load(['cliente', 'paquete', 'empleado', 'materiales', 'pagos']);

        return view('cruds.operaciones.show', compact('operacion'));
    }

    public function edit(Operacion $operacion)
    {
        return redirect()->route('operaciones.index');
    }

    public function update(Request $request, Operacion $operacion)
    {
        $user = Auth::user();
        $es_cliente = $user->esCliente();

        if ($es_cliente) {
            if ($operacion->cliente_id !== optional($user->cliente)->id) {
                abort(403, 'No tiene permiso para editar esta operación.');
            }
            if ($operacion->estado !== 'Pendiente') {
                return back()->withErrors([
                    'estado' => 'Solo puede modificar su solicitud mientras se encuentre en estado Pendiente.',
                ]);
            }
        }

        $validated = $request->validate([
            'paquete_id' => 'nullable|exists:paquetes,id',
            'fecha_recoleccion' => 'nullable|date|after_or_equal:' . $operacion->fecha_solicitud->toDateString(),
            'ubicacion' => 'required|string|min:5|max:500',
            'tipo_operacion' => 'required|in:Recolección,Clasificación,Transporte,Procesamiento,Gestión integral',
            'descripcion' => 'required|string|min:5|max:1000',
            'estado' => $es_cliente ? 'nullable|in:Pendiente,Cancelada' : 'required|in:Pendiente,Programada,En proceso,Finalizada,Cancelada',
            'observaciones' => 'nullable|string|max:1000',
            'materiales' => 'nullable|array',
            'materiales.*.material_id' => 'required_with:materiales|exists:materiales,id',
            'materiales.*.cantidad_kg' => 'required_with:materiales|numeric|min:0.1',
        ], [
            'fecha_recoleccion.after_or_equal' => 'La fecha de recolección no puede ser anterior a la fecha de solicitud (' . $operacion->fecha_solicitud->format('d/m/Y') . ').',
            'ubicacion.required' => 'La ubicación es obligatoria.',
            'tipo_operacion.required' => 'Debe seleccionar el tipo de operación.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'estado.in' => 'El estado seleccionado no está permitido.',
            'materiales.*.cantidad_kg.min' => 'La cantidad en kilogramos debe ser mayor a 0.',
        ]);

        DB::transaction(function () use ($validated, $operacion, $user, $es_cliente) {
            $presupuesto_total = 0;

            if (!empty($validated['paquete_id'])) {
                $paquete = Paquete::find($validated['paquete_id']);
                $presupuesto_total += (float) $paquete->precio;
            }

            if (!$es_cliente && isset($validated['materiales'])) {
                $sync_data = [];
                foreach ($validated['materiales'] as $item) {
                    $material = Material::findOrFail($item['material_id']);
                    $cantidad = (float) $item['cantidad_kg'];
                    $precio_unitario = (float) $material->precio_referencia;
                    $subtotal = round($cantidad * $precio_unitario, 2);

                    $sync_data[$material->id] = [
                        'cantidad_kg' => $cantidad,
                        'precio_unitario' => $precio_unitario,
                        'subtotal' => $subtotal,
                    ];
                    $presupuesto_total += $subtotal;
                }
                $operacion->materiales()->sync($sync_data);
            } else {
                $presupuesto_total += (float) $operacion->materiales()->sum('operacion_material.subtotal');
            }

            $datos_update = [
                'paquete_id' => $validated['paquete_id'] ?? $operacion->paquete_id,
                'fecha_recoleccion' => $validated['fecha_recoleccion'] ?? $operacion->fecha_recoleccion,
                'ubicacion' => $validated['ubicacion'],
                'tipo_operacion' => $validated['tipo_operacion'],
                'descripcion' => $validated['descripcion'],
                'presupuesto_total' => $presupuesto_total,
                'estado' => $validated['estado'] ?? $operacion->estado,
                'observaciones' => $validated['observaciones'] ?? null,
            ];

            if ($user->esEmpleado() && is_null($operacion->empleado_id)) {
                $datos_update['empleado_id'] = optional($user->empleado)->id;
            }

            $operacion->update($datos_update);
        });

        return redirect()
            ->route('operaciones.index')
            ->with('status', 'Operación actualizada correctamente.');
    }

    public function destroy(Operacion $operacion)
    {
        $user = Auth::user();
        if ($user->esCliente()) {
            abort(403, 'Los clientes no pueden eliminar operaciones; solo pueden cancelarlas si están pendientes.');
        }

        $operacion->delete();

        return redirect()
            ->route('operaciones.index')
            ->with('status', 'Operación eliminada correctamente.');
    }
}