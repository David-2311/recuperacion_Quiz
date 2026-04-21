<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = ['descripcion', 'iva'];

    public function hoteles()
    {
        return $this->hasMany(Hotel::class);
    }
}
