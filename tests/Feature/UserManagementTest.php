<?php
namespace Tests\Feature;
use App\Enums\Role;
use App\Models\User;
use App\Services\UserAdministration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_delete_or_demote_self(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role'=>Role::Admin])->save();
        $this->actingAs($admin)->deleteJson(route('users.destroy',$admin))->assertUnprocessable();
        $this->putJson(route('users.update',$admin), [
            'name'=>$admin->name,'email'=>$admin->email,'role'=>'user','is_active'=>true,
        ])->assertUnprocessable();
        $this->assertSame(Role::Admin,$admin->fresh()->role);
    }

    public function test_last_active_admin_is_protected_in_service(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role'=>Role::Admin])->save();
        $other = User::factory()->create();
        $this->expectException(ValidationException::class);
        app(UserAdministration::class)->save($other,$admin,['is_active'=>false]);
    }
}
