<?php
namespace App\Policies;
use App\Models\User;
class DonorPolicy extends PantryPolicy
{
    public function viewAny(User $user): bool { return $user->isAssistantAdmin(); }
}
