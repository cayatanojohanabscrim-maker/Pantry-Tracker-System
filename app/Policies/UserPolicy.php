<?php
namespace App\Policies;
use App\Models\User;
class UserPolicy extends PantryPolicy
{
    public function viewAny(User $user): bool { return false; }
    public function create(User $user): bool { return false; }
}
