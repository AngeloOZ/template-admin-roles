<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Users\Infrastructure\Eloquent\Models\User;
use App\Enums\DocumentType;

class UsersSeeder extends Seeder
{
    /**
     * Seed de usuarios del sistema
     */
    public function run(): void
    {
        $this->command->info('👤 Creando usuarios...');

        $this->createSuperAdmin();

        $this->command->info('✅ 1 usuario creado');
    }

    /**
     * Crear usuario Super Administrator
     */
    private function createSuperAdmin(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@services.com'],
            [
                'user_type' => 'admin',
                'first_name' => 'Super',
                'last_name' => 'Administrator',
                'password' => Hash::make('Services2025!'),
                'phone' => '+593999999999',
                'document_type' => DocumentType::CEDULA->value,
                'document_number' => '1234567890',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Asignar rol Super Administrator
        if (!$user->hasRole('super-administrator')) {
            $user->assignRole('super-administrator');
        }

        $this->command->line('  ✓ admin@services.com (super-administrator)');
    }
}
