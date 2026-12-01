<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Equipo;
use App\Models\Material;
use App\Models\Operacion;
use App\Models\Pago;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //8 tarjetas estadísticas
        $clientes_count = Cliente::count();$operaciones_count = Operacion::count();
        $operaciones_pendientes_count = Operacion::where('estado', 'Pendiente')->count();$operaciones_proceso_count = Operacion::where('estado', 'En proceso')->count();

        $operaciones_not_in_total = Operacion::whereNotIn('estado', ['Cancelada'])
            ->sum('presupuesto_total');
        $ingresos_sum = Pago::whereHas('operacion', function ($query) {$query->whereNotIn('estado', ['Cancelada']);
            })->sum('monto');
        $saldo_pendiente_sum = max(0, $operaciones_not_in_total -$ingresos_sum);

        $materiales_activos_count = Material::where('estado', true)->count();$equipos_disponibles_count = Equipo::where('estado', 'Activo')
            ->where('cantidad_disponible', '>', 0)
            ->count();

        //1. Operaciones por mes (groupBy)
        $operaciones_por_mes = Operacion::select(
                DB::raw("DATE_FORMAT(fecha_solicitud, '%Y-%m') as mes"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('mes')
            ->orderBy('mes', 'asc')
            ->get();

        //2. Ingresos por mes (groupBy + sum)
        $ingresos_por_mes = Pago::select(
                DB::raw("DATE_FORMAT(fecha_pago, '%Y-%m') as mes"),
                DB::raw('SUM(monto) as total')
            )
            ->groupBy('mes')
            ->orderBy('mes', 'asc')
            ->get();

        //3. Operaciones por estado (groupBy)
        $operaciones_por_estado = Operacion::select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->get();

        //4. Cinco clientes con más operaciones (withCount + orderBy)
        $clientes_top = Cliente::withCount('operaciones')
            ->orderBy('operaciones_count', 'desc')
            ->take(5)
            ->get();

        //5. Últimas cinco operaciones (with + orderBy)
        $operaciones_recientes = Operacion::with(['cliente', 'pagos'])
            ->orderBy('fecha_solicitud', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        //6. Materiales más gestionados por kilogramos (groupBy + sum)
        $materiales_top_kg = DB::table('operacion_material')
            ->join('materiales', 'operacion_material.material_id', '=', 'materiales.id')
            ->join('operaciones', 'operacion_material.operacion_id', '=', 'operaciones.id')
            ->whereNull('operaciones.deleted_at')
            ->whereNotIn('operaciones.estado', ['Cancelada'])
            ->select('materiales.nombre', DB::raw('SUM(operacion_material.cantidad_kg) as total_kg'))
            ->groupBy('materiales.id', 'materiales.nombre')
            ->orderBy('total_kg', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'clientes_count',
            'operaciones_count',
            'operaciones_pendientes_count',
            'operaciones_proceso_count',
            'ingresos_sum',
            'saldo_pendiente_sum',
            'materiales_activos_count',
            'equipos_disponibles_count',
            'operaciones_por_mes',
            'ingresos_por_mes',
            'operaciones_por_estado',
            'clientes_top',
            'operaciones_recientes',
            'materiales_top_kg'
        ));
    }
}