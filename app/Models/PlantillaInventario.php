<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PlantillaInventario extends Model
{
    protected $table = 'plantillas_inventario';
    protected $fillable = ['nombre', 'descripcion'];

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'plantilla_inventario_producto');
    }
}
