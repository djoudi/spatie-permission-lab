<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
class RolePermissionSeeder extends Seeder {
    public function run(): void {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $all = ['products.view','products.create','products.update','products.delete','users.manage'];
        foreach ($all as $name) Permission::findOrCreate($name,'web');
        foreach (['admin'=>$all,'gestionnaire'=>array_slice($all,0,3),'lecteur'=>['products.view']] as $name=>$permissions) {
            Role::findOrCreate($name,'web')->syncPermissions($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
