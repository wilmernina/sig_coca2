<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrador', 'slug' => 'admin'],
            ['name' => 'Operador', 'slug' => 'operador'],
            ['name' => 'Visor', 'slug' => 'visor'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }

        $adminRole = Role::where('slug', 'admin')->first();

        $adminName = env('SIGCOCA_ADMIN_NAME', 'Administrador');
        $adminEmail = env('SIGCOCA_ADMIN_EMAIL', 'admin@sigcoca.local');
        $adminPassword = env('SIGCOCA_ADMIN_PASSWORD', 'Sigcoca123');

        User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPassword),
                'role_id' => $adminRole?->id,
                'status' => true,
            ]
        );
    }
}
