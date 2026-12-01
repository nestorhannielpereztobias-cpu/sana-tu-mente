<?php

namespace App\Models;

class ResultadoEscala extends ModeloBase
{
    protected $table = 'resultado_escala';

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function escala()
    {
        return $this->belongsTo(Escala::class, 'escala_id');
    }
}