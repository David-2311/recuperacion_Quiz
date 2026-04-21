<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Particular extends Model
{
    protected $fillable = ['nombre', 'direccion', 'tfno'];

    public function habitaciones()
    {
        return $this->belongsToMany(Habitacion::class, 'reservas_particulares')
                    ->withPivot('fecha_ini', 'fecha_fin')
                    ->withTimestamps();
    }
}
