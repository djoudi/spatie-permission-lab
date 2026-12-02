<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class RbacTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(\Database\Seeders\RolePermissionSeeder::class); }
    public function test_reader_cannot_write(): void {
        $user=User::factory()->create()->assignRole('lecteur');
        $this->actingAs($user)->get('/products')->assertOk();
        $this->post('/products/demo/create')->assertForbidden();
        $this->get('/users')->assertForbidden();
    }
    public function test_manager_can_create_not_delete(): void {
        $user=User::factory()->create()->assignRole('gestionnaire');
        $this->actingAs($user)->post('/products/demo/create')->assertRedirect();
        $this->post('/products/demo/delete')->assertForbidden();
    }
    public function test_admin_can_change_role_but_not_grant_admin(): void {
        $admin=User::factory()->create()->assignRole('admin');
        $reader=User::factory()->create()->assignRole('lecteur');
        $this->actingAs($admin)->post(route('users.role',$reader),['role'=>'gestionnaire'])->assertRedirect();
        $this->assertTrue($reader->fresh()->hasRole('gestionnaire'));
        $this->post(route('users.role',$reader),['role'=>'admin'])->assertSessionHasErrors('role');
    }
}
