<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    protected $fillable = ['codigo', 'tipo', 'hotel_id'];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function agencias()
    {
        return $this->belongsToMany(Agencia::class, 'reservas_agencias')
                    ->withPivot('fecha_ini', 'fecha_fin')
                    ->withTimestamps();
    }

    public function particulares()
    {
        return $this->belongsToMany(Particular::class, 'reservas_particulares')
                    ->withPivot('fecha_ini', 'fecha_fin')
                    ->withTimestamps();
    }
}
