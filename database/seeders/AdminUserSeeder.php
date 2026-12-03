<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('mrec.admin.email');
        $password = config('mrec.admin.password');

        if (! $email || ! $password) {
            throw new RuntimeException('Define MREC_ADMIN_EMAIL y MREC_ADMIN_PASSWORD en .env antes de crear el usuario administrador.');
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Administrador', 'password' => $password, 'is_admin' => true],
        );
    }
}
