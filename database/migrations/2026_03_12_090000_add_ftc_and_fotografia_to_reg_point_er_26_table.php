<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reg_point_er_26', function (Blueprint $table) {
            $table->string('ftc')->nullable()->after('ggtt');
            $table->text('fotografia')->nullable()->after('ftc');
        });
    }

    public function down(): void
    {
        Schema::table('reg_point_er_26', function (Blueprint $table) {
            $table->dropColumn(['ftc', 'fotografia']);
        });
    }
};
