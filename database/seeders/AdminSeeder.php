<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'admin')->first();

        User::updateOrCreate(
            [
                'email' => 'admin@takumi.test',
            ],
            [
                'role_id'     => $role->id,
                'name'        => 'Admin Takumi',
                'phone'       => '081234567890',
                'institution' => 'Politeknik Takumi',
                'password'    => Hash::make('admin123'),
            ]
        );
    }
}