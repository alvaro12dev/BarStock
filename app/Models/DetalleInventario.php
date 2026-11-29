<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventario extends Model
{
    protected $table = 'inventarios';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_cierre',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_cierre' => 'date',
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleInventario::class);
    }
}
