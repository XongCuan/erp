<?php

namespace Database\Seeders;

use Domains\Admin\Models\Admin;
use Domains\Core\Enums\AdminRole;
use Domains\Core\Enums\DefaultStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //]
        Admin::create([
            'username' => 'admin',
            'fullname' => 'Admin',
            'email' => 'admin@gmail.com',
            'status' => DefaultStatus::Published->value,
            'is_superadmin' => true,
            'role' => AdminRole::ADMIN,
            'password' => Hash::make('123')
        ]);
    }
}
