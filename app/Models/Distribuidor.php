<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distribuidor extends Model
{
    protected $table = 'distribuidores';

    protected $fillable = [
        'nombre',
        'contacto',
        'telefono',
        'observaciones',
        'activo',
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }
}