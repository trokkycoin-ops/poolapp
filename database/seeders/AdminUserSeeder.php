<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'carlos@email.com'],
            [
                'name' => 'Carlos Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // Operador
        User::updateOrCreate(
            ['email' => 'pedro@email.com'],
            [
                'name' => 'Pedro Operador',
                'password' => Hash::make('operador123'),
                'role' => 'operator',
                'status' => 'active',
            ]
        );

        // Membros ativos
        User::updateOrCreate(
            ['email' => 'joao@email.com'],
            [
                'name' => 'João Membro',
                'password' => Hash::make('membro123'),
                'role' => 'member',
                'status' => 'active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'maria@email.com'],
            [
                'name' => 'Maria Membro',
                'password' => Hash::make('membro123'),
                'role' => 'member',
                'status' => 'active',
            ]
        );

        // Membros pendentes
        User::updateOrCreate(
            ['email' => 'patricia@email.com'],
            [
                'name' => 'Patrícia Pendente',
                'password' => Hash::make('membro123'),
                'role' => 'member',
                'status' => 'pending',
            ]
        );

        User::updateOrCreate(
            ['email' => 'lucas@email.com'],
            [
                'name' => 'Lucas Pendente',
                'password' => Hash::make('membro123'),
                'role' => 'member',
                'status' => 'pending',
            ]
        );

        $this->command->info('Demo users created successfully.');
    }
}