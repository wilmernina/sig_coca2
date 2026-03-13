<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensuras_coca', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->date('fecha');
            $blueprint->string('unidad_ejecutora'); // UDESY o UDESTRO
            $blueprint->string('tipo_zona'); // AUTORIZADA o NO AUTORIZADA
            $blueprint->string('ubicacion_detalle'); // Provincia, Municipio, Federación, Area o Departamento
            $blueprint->decimal('del_dia', 10, 4)->default(0);
            $blueprint->decimal('del_mes', 10, 4)->default(0);
            $blueprint->decimal('acumulado_anual', 10, 4)->default(0);
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensuras_coca');
    }
};
