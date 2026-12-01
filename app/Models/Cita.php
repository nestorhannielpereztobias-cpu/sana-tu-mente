<?php

namespace App\Models;

class Cita extends ModeloBase
{
    protected $table = 'cita';
    protected $casts = ['fecha_hora' => 'datetime'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function especialista()
    {
        return $this->belongsTo(Especialista::class, 'especialista_id');
    }
}