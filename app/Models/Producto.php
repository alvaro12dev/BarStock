<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'distribuidor_id',
        'categoria_id',
        'nombre',
        'unidad_medida',
        'observaciones',
        'activo',
        'stock_minimo',
    ];

    public function distribuidor(): BelongsTo
    {
        return $this->belongsTo(Distribuidor::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function detallesInventario(): HasMany
    {
        return $this->hasMany(DetalleInventario::class);
    }

    public function plantillas(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(PlantillaInventario::class, 'plantilla_inventario_producto');
    }
}
