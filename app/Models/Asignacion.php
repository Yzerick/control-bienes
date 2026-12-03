<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    protected $fillable = [
        'usuario_id',
        'fecha_entrega',
        'observacion',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function bienes()
    {
        return $this->belongsToMany(Bien::class, 'asignacion_bien')->withTimestamps();
    }
}
