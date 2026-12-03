<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bien extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'marca_id',
        'modelo',
        'estado',
        'descripcion',
        'categoria_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function asignaciones()
    {
        return $this->belongsToMany(Asignacion::class, 'asignacion_bien')->withTimestamps();
    }
}
