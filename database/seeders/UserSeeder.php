<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::withTrashed()->firstOrCreate(
            ['email' => 'user@pantry.test'],
            ['name' => Role::User->label(), 'password' => 'User@12345'],
        );
    }
}
