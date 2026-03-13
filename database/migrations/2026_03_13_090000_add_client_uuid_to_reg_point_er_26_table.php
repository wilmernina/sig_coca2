<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reg_point_er_26', function (Blueprint $table) {
            $table->uuid('client_uuid')->nullable()->after('id');
            $table->unique(['id_user', 'client_uuid'], 'reg_point_er_26_user_client_uuid_unique');
        });
    }

    public function down(): void
    {
        Schema::table('reg_point_er_26', function (Blueprint $table) {
            $table->dropUnique('reg_point_er_26_user_client_uuid_unique');
            $table->dropColumn('client_uuid');
        });
    }
};
