<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegPointEr26 extends Model
{
    protected $table = 'reg_point_er_26';

    protected $fillable = [
        'client_uuid',
        'geom',
        'usuario',
        'tipo',
        'ggtt',
        'ftc',
        'fotografia',
        'observaciones',
        'sup_est',
        'id_user',
        'X',
        'Y',
    ];

    public $timestamps = true;
}
