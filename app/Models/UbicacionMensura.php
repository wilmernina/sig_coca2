<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UbicacionMensura extends Model
{
    protected $table = 'ubicacion_mensuras';

    protected $fillable = [
        'unidad_ejecutora',
        'tipo_zona',
        'provincia_federacion',
        'municipio_area',
        'orden',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];
}
