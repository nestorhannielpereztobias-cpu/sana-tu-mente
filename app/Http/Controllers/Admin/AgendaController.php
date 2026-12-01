<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->query('estado');
        $periodo = $request->query('periodo', 'proximas');

        $citas = Cita::with('usuario')
            ->when(in_array($estado, ['agendada', 'cancelada'], true), fn ($q) => $q->where('estado', $estado))
            ->when($periodo === 'proximas', fn ($q) => $q->where('fecha_hora', '>=', now()))
            ->when($periodo === 'pasadas', fn ($q) => $q->where('fecha_hora', '<', now()))
            ->orderBy('fecha_hora', $periodo === 'pasadas' ? 'desc' : 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.agenda.index', compact('citas', 'estado', 'periodo'));
    }

    public function cancelar(Cita $cita)
    {
        if ($cita->estado === 'agendada') {
            $cita->update(['estado' => 'cancelada', 'clave_unica' => null]);
        }

        return back()->with('ok', 'Cita cancelada.');
    }
}