<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensuraCoca extends Model
{
    protected $table = 'mensuras_coca';

    protected $fillable = [
        'fecha',
        'unidad_ejecutora',
        'tipo_zona',
        'ubicacion_detalle',
        'del_dia',
        'del_mes',
        'acumulado_anual',
    ];

    protected $casts = [
        'fecha' => 'date',
        'del_dia' => 'float',
        'del_mes' => 'float',
        'acumulado_anual' => 'float',
    ];
}
