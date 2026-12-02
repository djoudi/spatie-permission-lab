<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call(RolePermissionSeeder::class);
        if (!app()->environment('local','testing')) return;
        foreach (['admin','gestionnaire','lecteur'] as $role) {
            $user=User::firstOrCreate(['email'=>"$role@gestock.test"],['name'=>ucfirst($role),'password'=>Hash::make('Lab2026!Demo')]);
            $user->syncRoles([$role]);
        }
    }
}
