<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Especialista;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        return view('public.citas.index', [
            'citas' => Cita::where('user_id', $request->user()->id)->orderByDesc('fecha_hora')->paginate(10),
        ]);
    }

    public function agendar(Request $request, Especialista $especialista)
    {
        abort_unless($especialista->activo, 404);
        abort_unless($request->user()->puedeAgendar(), 403);

        $datos = $request->validate(['fecha_hora' => 'required|date_format:Y-m-d H:i']);

        // Se revisa contra los espacios libres reales: no se confía en lo que envía el navegador
        $especialista->load('horarios');
        $espacio = null;
        foreach ($especialista->espaciosLibres() as $dia) {
            foreach ($dia['espacios'] as $e) {
                if ($e['valor'] === $datos['fecha_hora']) {
                    $espacio = $e;
                }
            }
        }

        if (! $espacio) {
            return back()->withErrors(['fecha_hora' => 'Ese horario ya no está disponible.']);
        }

        $inicio = Carbon::createFromFormat('Y-m-d H:i', $datos['fecha_hora']);

        $choque = Cita::where('user_id', $request->user()->id)
            ->where('estado', 'agendada')->where('fecha_hora', $inicio)->exists();
        if ($choque) {
            return back()->withErrors(['fecha_hora' => 'Ya tienes otra cita a esa misma hora.']);
        }

        try {
            Cita::create([
                'user_id' => $request->user()->id,
                'especialista_id' => $especialista->id,
                'especialista_nombre' => $especialista->nombre,
                'fecha_hora' => $inicio,
                'duracion_minutos' => $espacio['duracion'],
                'estado' => 'agendada',
                'clave_unica' => $especialista->id . '|' . $inicio->format('Y-m-d H:i'),
            ]);
        } catch (UniqueConstraintViolationException $e) {
            return back()->withErrors(['fecha_hora' => 'Alguien reservó ese horario justo antes que tú.']);
        }

        return redirect()->route('citas.index')->with('ok', 'Cita agendada con ' . $especialista->nombre . '.');
    }

    public function cancelar(Request $request, Cita $cita)
    {
        abort_unless($cita->user_id === $request->user()->id, 404);

        if ($cita->estado !== 'agendada' || $cita->fecha_hora->isPast()) {
            return back()->withErrors(['cita' => 'Esta cita ya no se puede cancelar.']);
        }

        $cita->update(['estado' => 'cancelada', 'clave_unica' => null]);

        return back()->with('ok', 'Cita cancelada.');
    }
}