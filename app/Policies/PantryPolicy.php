<?php
namespace App\Policies;
use App\Models\User;
class PantryPolicy
{
    public function before(User $user): ?bool { return $user->isAdmin() ? true : null; }
    public function viewAny(User $user): bool { return true; }
    public function view(User $user): bool { return $this->viewAny($user); }
    public function create(User $user): bool { return $user->isAssistantAdmin(); }
    public function update(User $user): bool { return $this->create($user); }
    public function delete(User $user): bool { return false; }
}
