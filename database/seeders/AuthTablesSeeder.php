<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Auth\Permission;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function () {
            $rootRole = Role::create([
                'name'         => Role::ROOT,
                'display_name' => 'Root-User',
                'description'  => 'System Root User',
            ]);

            $adminRole = Role::create([
                'name'         => Role::ADMIN,
                'display_name' => 'System-Administrator',
                'description'  => 'System Administrator',
            ]);

            $customerRole = Role::create([
                'name'         => Role::CUSTOMER,
                'display_name' => 'System-Administrator',
                'description'  => 'System Administrator',
            ]);

            $rootPermission = Permission::create([
                'name'         => Permission::ROOT,
                'display_name' => 'All Permissions',
                'description'  => 'All Permissions',
            ]);

            $rootRole->permissions()->attach($rootPermission->id);

            $admin_email = env('ORG_ADMIN', 'admin@' . config('app.domain'));
            /**
             * @var User $rootUser
             */
            $rootUser = User::factory()->create([
                'email'    => app()->environment('local', 'staging') ? 'real.ncjoes@gmail.com' : $admin_email,
                'password' => bcrypt('admin-secret'),
            ]);
            $rootUser->roles()->attach([$rootRole->id, $adminRole->id, $customerRole->id]);
            $rootUser->permissions()->attach([$rootPermission->id]);

        });
    }
}
