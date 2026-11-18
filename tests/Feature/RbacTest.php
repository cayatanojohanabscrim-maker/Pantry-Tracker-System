<?php
namespace Tests\Feature;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
class RbacTest extends TestCase
{
    use RefreshDatabase;

    public static function roles(): array
    {
        return array_map(fn (Role $role) => [$role], Role::cases());
    }

    #[DataProvider('roles')]
    public function test_role_navigation_and_route_permissions(Role $role): void
    {
        $user = User::factory()->create();
        $user->forceFill(['role'=>$role])->save();
        $this->actingAs($user);
        $staff = $role !== Role::User;
        $admin = $role === Role::Admin;
        foreach ([
            'dashboard'=>true,'profile.edit'=>true,'items.index'=>true,'categories.index'=>true,'donations.index'=>true,
            'items.create'=>$staff,'categories.create'=>$staff,'donors.index'=>$staff,'donations.create'=>$staff,
            'donors.create'=>$staff,'reports.index'=>$staff,'reports.export'=>$staff,
            'users.index'=>$admin,'users.create'=>$admin,'activity.index'=>$admin,
        ] as $name=>$allowed) {
            $this->get(route($name))->assertStatus($allowed ? 200 : 403);
            $response = $this->get(route($name), ['X-Requested-With'=>'XMLHttpRequest'])->assertStatus($allowed ? 200 : 403);
            if (! $allowed) $response->assertJson(['success'=>false]);
        }
        if (! $staff) {
            $this->postJson(route('items.store'), [])->assertForbidden();
            $this->get(route('dashboard'))->assertDontSee('Recent Donations');
        }
    }
}
