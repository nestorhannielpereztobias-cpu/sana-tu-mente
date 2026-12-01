<?php

namespace App\Models;

class Especialista extends ModeloBase
{
    protected $table = 'especialista';
    protected $casts = ['activo' => 'boolean'];

    public function servicios()
    {
        return $this->hasMany(ServicioEspecialista::class, 'especialista_id')->orderBy('posicion');
    }

    public function padecimientos()
    {
        return $this->hasMany(PadecimientoEspecialista::class, 'especialista_id')->orderBy('posicion');
    }

    public function formaciones()
    {
        return $this->hasMany(FormacionEspecialista::class, 'especialista_id')->orderBy('posicion');
    }

    public function horarios()
    {
        return $this->hasMany(HorarioEspecialista::class, 'especialista_id')
            ->orderBy('dia_semana')->orderBy('hora_inicio');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'especialista_id');
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->urlImagen($this->foto);
    }

    // Horarios libres de los próximos $dias días, agrupados por fecha
    public function espaciosLibres(int $dias = 14): array
    {
        $porDia = $this->horarios->groupBy('dia_semana');
        $hoy = now()->startOfDay();
        $limite = now()->addHours(2); // anticipación mínima

        $ocupados = $this->citas()
            ->where('estado', 'agendada')
            ->whereBetween('fecha_hora', [$hoy, $hoy->copy()->addDays($dias)->endOfDay()])
            ->get()
            ->map(fn ($c) => $c->fecha_hora->format('Y-m-d H:i'))
            ->all();

        $resultado = [];

        for ($i = 0; $i <= $dias; $i++) {
            $dia = $hoy->copy()->addDays($i);
            $reglas = $porDia->get($dia->isoWeekday());
            if (! $reglas) {
                continue;
            }

            $espacios = [];
            foreach ($reglas as $h) {
                $fin = $dia->copy()->setTimeFromTimeString($h->hora_fin);
                $t = $dia->copy()->setTimeFromTimeString($h->hora_inicio);

                while ($t->copy()->addMinutes($h->duracion_minutos)->lte($fin)) {
                    $valor = $t->format('Y-m-d H:i');
                    if ($t->gte($limite) && ! in_array($valor, $ocupados, true)) {
                        $espacios[$t->format('H:i')] = ['valor' => $valor, 'duracion' => $h->duracion_minutos];
                    }
                    $t->addMinutes($h->duracion_minutos);
                }
            }

            if ($espacios) {
                ksort($espacios);
                $resultado[$dia->format('Y-m-d')] = ['fecha' => $dia, 'espacios' => $espacios];
            }
        }

        return $resultado;
    }
}