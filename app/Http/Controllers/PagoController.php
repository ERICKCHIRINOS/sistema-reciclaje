<?php

namespace App\Http\Controllers;

use App\Models\Operacion;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PagoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Pago::with(['operacion.cliente', 'usuario']);

        if ($user->esCliente()) {
            $cliente_id = optional($user->cliente)->id ?? 0;
            $query->whereHas('operacion', function ($q) use ($cliente_id) {
                $q->where('cliente_id', $cliente_id);
            });
        }

        $query = Pago::with(['operacion.cliente', 'usuario']);

        if ($request->filled('operacion_id')) {
            $query->where('operacion_id', $request->operacion_id);
        }

        if ($request->filled('fecha_exacta')) {
            $query->whereDate('fecha_pago', $request->fecha_exacta);
        }

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha_pago', [$request->fecha_inicio, $request->fecha_fin]);
        }

        $pagos = $query->orderBy('fecha_pago', 'desc')->orderBy('id', 'desc')->get();
        $pagos_count = $pagos->count();
        $pagos_sum = $pagos->sum('monto');

        $operaciones_activas = Operacion::with(['cliente', 'pagos'])
            ->whereNotIn('estado', ['Cancelada'])
            ->orderBy('fecha_solicitud', 'desc')
            ->get();

        return view('cruds.pagos.index', compact(
            'pagos',
            'pagos_count',
            'pagos_sum',
            'operaciones_activas'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('pagos.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'operacion_id' => 'required|exists:operaciones,id',
            'fecha_pago' => 'required|date|before_or_equal:today',
            'monto' => 'required|numeric|min:0.01|max:99999999.99',
            'metodo_pago' => 'required|in:Efectivo,Transferencia bancaria,Depósito bancario,Pago con tarjeta',
            'referencia' => 'nullable|string|max:150',
            'observacion' => 'nullable|string|max:1000',
        ], [
            'operacion_id.required' => 'Debe seleccionar una operación.',
            'operacion_id.exists' => 'La operación seleccionada no existe.',
            'fecha_pago.required' => 'La fecha de pago es obligatoria.',
            'fecha_pago.date' => 'La fecha de pago no tiene un formato válido.',
            'fecha_pago.before_or_equal' => 'La fecha de pago no puede ser una fecha futura.',
            'monto.required' => 'El monto del pago es obligatorio.',
            'monto.numeric' => 'El monto debe ser un valor numérico.',
            'monto.min' => 'El monto del pago debe ser mayor a 0.',
            'metodo_pago.required' => 'Debe seleccionar un método de pago.',
            'metodo_pago.in' => 'El método de pago seleccionado no es válido.',
        ]);

        $operacion = Operacion::findOrFail($validated['operacion_id']);

        if ($operacion->estado === 'Cancelada') {
            return back()
                ->withErrors(['operacion_id' => 'No se pueden registrar pagos en una operación cancelada.'])
                ->withInput();
        }

        $saldo_pendiente = $operacion->saldoPendiente();
        if ((float) $validated['monto'] > $saldo_pendiente) {
            return back()
                ->withErrors([
                    'monto' => 'El monto supera el saldo pendiente de la operación (L ' . number_format($saldo_pendiente, 2) . ').',
                ])
                ->withInput();
        }

        Pago::create([
            'operacion_id' => $validated['operacion_id'],
            'user_id' => Auth::id(),
            'fecha_pago' => $validated['fecha_pago'],
            'monto' => $validated['monto'],
            'metodo_pago' => $validated['metodo_pago'],
            'referencia' => $validated['referencia'] ?? null,
            'observacion' => $validated['observacion'] ?? null,
        ]);

        return redirect()
            ->route('pagos.index')
            ->with('status', 'Pago registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pago $pago)
    {
        return redirect()->route('pagos.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pago $pago)
    {
        return redirect()->route('pagos.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pago $pago)
    {
        $validated = $request->validate([
            'fecha_pago' => 'required|date|before_or_equal:today',
            'monto' => 'required|numeric|min:0.01|max:99999999.99',
            'metodo_pago' => 'required|in:Efectivo,Transferencia bancaria,Depósito bancario,Pago con tarjeta',
            'referencia' => 'nullable|string|max:150',
            'observacion' => 'nullable|string|max:1000',
        ], [
            'fecha_pago.required' => 'La fecha de pago es obligatoria.',
            'fecha_pago.before_or_equal' => 'La fecha de pago no puede ser una fecha futura.',
            'monto.required' => 'El monto del pago es obligatorio.',
            'monto.min' => 'El monto debe ser mayor a 0.',
            'metodo_pago.required' => 'Debe seleccionar un método de pago.',
            'metodo_pago.in' => 'El método de pago seleccionado no es válido.',
        ]);

        $operacion = $pago->operacion;
        $otros_pagos = (float) $operacion->pagos()->where('id', '!=', $pago->id)->sum('monto');
        $saldo_disponible = max(0, (float) $operacion->presupuesto_total - $otros_pagos);

        if ((float) $validated['monto'] > $saldo_disponible) {
            return back()
                ->withErrors([
                    'monto' => 'El monto actualizado supera el saldo pendiente de la operación (L ' . number_format($saldo_disponible, 2) . ').',
                ])
                ->withInput();
        }

        $pago->update($validated);

        return redirect()
            ->route('pagos.index')
            ->with('status', 'Pago actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pago $pago)
    {
        $pago->delete();

        return redirect()
            ->route('pagos.index')
            ->with('status', 'Pago eliminado correctamente.');
    }
}