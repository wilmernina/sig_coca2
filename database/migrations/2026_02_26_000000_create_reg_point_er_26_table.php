<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reg_point_er_26', function (Blueprint $table) {
            $table->id();
            $table->string('usuario')->nullable();
            $table->string('tipo')->nullable(); // Erradicación Racionalización / Reconocimiento
            $table->string('ggtt')->nullable(); // Campamento - GGTTA
            $table->double('sup_est')->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->double('X')->nullable();
            $table->double('Y')->nullable();
            $table->timestamps();
        });

        // Add geometry column using raw SQL for PostGIS
        DB::statement('ALTER TABLE reg_point_er_26 ADD COLUMN geom geometry(Point, 4326)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reg_point_er_26');
    }
};
