<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ubicacion_mensuras', function (Blueprint $table) {
            $table->id();
            $table->string('unidad_ejecutora'); // UDESY o UDESTRO
            $table->string('tipo_zona'); // AUTORIZADA o NO AUTORIZADA
            $table->string('provincia_federacion'); // Ej: FRANZ TAMAYO o F.U.C.U.
            $table->string('municipio_area')->nullable(); // Ej: APOLO o PARQUE NACIONAL CARRASCO
            $table->integer('orden')->default(0); // Para ordenar la visualización
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ubicacion_mensuras');
    }
};
