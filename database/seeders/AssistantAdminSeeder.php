<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AssistantAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::withTrashed()->firstOrNew(['email' => 'assistant@pantry.test']);
        $user->forceFill([
            'name' => 'Pantry Assistant',
            'password' => Hash::make(env('SEED_ASSISTANT_PASSWORD', 'Assistant@12345') ?: 'Assistant@12345'),
            'role' => Role::AssistantAdmin,
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'deleted_at' => null,
        ])->save();

        $this->command?->warn('Change these default passwords before deploying.');
    }
}
