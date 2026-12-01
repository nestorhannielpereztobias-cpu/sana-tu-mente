<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Especialista;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HorarioController extends Controller
{
    public function edit(Especialista $especialista)
    {
        $especialista->load('horarios');
        return view('admin.horarios.form', ['item' => $especialista]);
    }

    public function update(Request $request, Especialista $especialista)
    {
        $d = $request->validate([
            'horarios' => 'nullable|array',
            'horarios.*.dia_semana' => 'required|integer|between:1,7',
            'horarios.*.hora_inicio' => 'required|date_format:H:i',
            'horarios.*.hora_fin' => 'required|date_format:H:i',
            'horarios.*.duracion_minutos' => 'required|integer|between:10,240',
        ]);

        foreach ($d['horarios'] ?? [] as $h) {
            $minutos = (strtotime($h['hora_fin']) - strtotime($h['hora_inicio'])) / 60;
            if ($minutos < $h['duracion_minutos']) {
                throw ValidationException::withMessages([
                    'horarios' => 'En cada fila, la hora final debe ser posterior a la inicial y alcanzar al menos para una cita.',
                ]);
            }
        }

        DB::transaction(function () use ($especialista, $d) {
            $especialista->horarios()->delete();
            foreach ($d['horarios'] ?? [] as $h) {
                $especialista->horarios()->create([
                    'dia_semana' => $h['dia_semana'],
                    'hora_inicio' => $h['hora_inicio'],
                    'hora_fin' => $h['hora_fin'],
                    'duracion_minutos' => $h['duracion_minutos'],
                ]);
            }
        });

        return redirect()->route('admin.specialists.index')->with('ok', 'Horario actualizado.');
    }
}