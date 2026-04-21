<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = ['nombre', 'direccion', 'tfno', 'anio', 'categoria_id'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function habitaciones()
    {
        return $this->hasMany(Habitacion::class);
    }
}
