<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class AuthLabTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(\Database\Seeders\RolePermissionSeeder::class); }
    public function test_guest_is_redirected(): void { $this->get('/dashboard')->assertRedirect('/login'); }
    public function test_registration_hashes_password(): void {
        $this->post('/register',['name'=>'Test','email'=>'test@example.test','password'=>'Secret123!','password_confirmation'=>'Secret123!'])->assertRedirect('/login');
        $this->assertTrue(Hash::check('Secret123!',User::where('email','test@example.test')->firstOrFail()->password));
    }
    public function test_login_and_logout(): void {
        $user=User::factory()->create(['password'=>Hash::make('Secret123!')]);
        $this->post('/login',['email'=>$user->email,'password'=>'Secret123!'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');
    }
    public function test_wrong_password(): void {
        $user=User::factory()->create();
        $this->post('/login',['email'=>$user->email,'password'=>'incorrect'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
