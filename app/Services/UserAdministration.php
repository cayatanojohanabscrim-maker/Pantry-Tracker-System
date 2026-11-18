<?php
namespace App\Services;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class UserAdministration
{
    public function save(User $actor, User $target, array $data = [], bool $delete = false): User
    {
        return DB::transaction(function () use ($actor, $target, $data, $delete) {
            $admins = User::where('role', Role::Admin->value)->where('is_active', true)->orderBy('id')->lockForUpdate()->get();
            $target = $target->exists ? User::lockForUpdate()->findOrFail($target->id) : $target;
            $role = isset($data['role']) ? Role::from($data['role']) : $target->role;
            $active = isset($data['is_active']) ? (bool) $data['is_active'] : $target->is_active;
            if ($delete || $role !== Role::Admin || ! $active) {
                if ($actor->is($target)) {
                    throw ValidationException::withMessages(['role'=>'You cannot delete, deactivate, or demote your own account.']);
                }
                if ($admins->count() === 1 && $admins->first()->is($target)) {
                    throw ValidationException::withMessages(['role'=>'The last active admin cannot be removed.']);
                }
            }
            if ($delete) {
                $target->delete();
                return $target;
            }
            $target->fill(array_filter($data, fn ($value) => $value !== null));
            $target->role = $role;
            $target->is_active = $active;
            $target->save();
            return $target;
        }, 3);
    }
}
