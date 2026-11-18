<?php
namespace Tests\Feature;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_ignores_role_and_status(): void
    {
        $this->postJson(route('register.store'), ['name'=>'A Person','email'=>'person@example.test',
            'password'=>'Example123','password_confirmation'=>'Example123','role'=>'admin','is_active'=>false])->assertOk();
        $user = User::firstOrFail();
        $this->assertSame(Role::User, $user->role);
        $this->assertTrue($user->is_active);
        $this->assertDatabaseHas('activity_logs', ['action'=>'create','subject_id'=>$user->id]);
    }

    public function test_inactive_account_is_blocked_and_attempts_are_throttled(): void
    {
        $user = User::factory()->create(['password'=>'Example123']);
        $user->forceFill(['is_active'=>false])->save();
        $payload = ['email'=>$user->email,'password'=>'Example123'];
        for ($attempt=0; $attempt<5; $attempt++) {
            $this->postJson(route('login.store'), $payload)->assertUnprocessable();
        }
        $this->postJson(route('login.store'), $payload)->assertTooManyRequests();
        $this->assertGuest();
        $this->actingAs($user)->getJson(route('dashboard'))->assertUnauthorized();
        $this->assertGuest();
    }
}
