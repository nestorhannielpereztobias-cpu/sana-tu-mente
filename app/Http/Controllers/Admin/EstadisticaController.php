<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Escala;
use App\Models\ResultadoEscala;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class EstadisticaController extends Controller
{
    public function index(Request $request)
    {
        $f = $request->validate([
            'escala' => 'nullable|integer',
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date|after_or_equal:desde',
        ]);

        $escalaId = $f['escala'] ?? null;
        $desde = $f['desde'] ?? null;
        $hasta = $f['hasta'] ?? null;

        // Solo pacientes y agendadores: las pruebas del administrador no cuentan
        $base = ResultadoEscala::query()
            ->where('rol_usuario', '!=', 'administrador')
            ->when($escalaId, fn ($q) => $q->where('escala_id', $escalaId))
            ->when($desde, fn ($q) => $q->where('creado_en', '>=', Carbon::parse($desde)->startOfDay()))
            ->when($hasta, fn ($q) => $q->where('creado_en', '<=', Carbon::parse($hasta)->endOfDay()));

        $total = (clone $base)->count();
        $personas = (clone $base)->distinct()->count('user_id');
        $promedio = $total ? round((clone $base)->avg('puntaje'), 1) : 0;

        // Distribución por rango obtenido
        $porRango = (clone $base)
            ->selectRaw('rango_minimo, rango_maximo, rango_texto, count(*) as total')
            ->groupBy('rango_minimo', 'rango_maximo', 'rango_texto')
            ->orderBy('rango_minimo')
            ->get()
            ->map(function ($r) use ($total) {
                $r->etiqueta = $r->rango_texto
                    ? "{$r->rango_minimo}–{$r->rango_maximo}: " . \Illuminate\Support\Str::limit($r->rango_texto, 40)
                    : 'Sin interpretación';
                $r->porcentaje = $total ? round($r->total * 100 / $total, 1) : 0;
                return $r;
            });

        // Resumen por escala (cuando no se filtra una sola)
        $porEscala = $escalaId ? collect() : (clone $base)
            ->selectRaw('escala_nombre, count(*) as total, avg(puntaje) as promedio')
            ->groupBy('escala_nombre')
            ->orderByDesc('total')
            ->get();

        return view('admin.stats.index', [
            'escalas' => Escala::orderBy('nombre')->get(),
            'escalaId' => $escalaId,
            'desde' => $desde,
            'hasta' => $hasta,
            'total' => $total,
            'personas' => $personas,
            'promedio' => $promedio,
            'porRango' => $porRango,
            'porEscala' => $porEscala,
        ]);
    }
}