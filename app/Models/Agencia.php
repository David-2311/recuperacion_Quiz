<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agencia extends Model
{
    protected $fillable = ['nombre', 'direccion', 'tfno', 'nombre_persona'];

    public function habitaciones()
    {
        return $this->belongsToMany(Habitacion::class, 'reservas_agencias')
                    ->withPivot('fecha_ini', 'fecha_fin')
                    ->withTimestamps();
    }
}
