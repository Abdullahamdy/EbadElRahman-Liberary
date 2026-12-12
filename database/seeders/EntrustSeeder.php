<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class EntrustSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create();

        // Create Roles
        $adminRole = Role::create(['name' => 'admin']);
        $supervisorRole = Role::create(['name' => 'supervisor']);
        $customerRole = Role::create(['name' => 'customer']);

        // Create Admin
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'System',
            'username' => 'admin',
            'email' => 'admin@email.com',
            'email_verified_at' => now(),
            'mobile' => '01012589733',
            'password' => bcrypt('123123123'),
            'status' => 1,
            'remember_token' => Str::random(10),
        ]);
        $admin->assignRole($adminRole);

        // Create Supervisor
        $supervisor = User::create([
            'first_name' => 'Supervisor',
            'last_name' => 'System',
            'username' => 'supervisor',
            'email' => 'supervisor@email.com',
            'email_verified_at' => now(),
            'mobile' => '01090965914',
            'password' => bcrypt('123123123'),
            'status' => 1,
            'remember_token' => Str::random(10),
        ]);
        $supervisor->assignRole($supervisorRole);

        // Create Customer
        $customer = User::create([
            'first_name' => 'Abdullah',
            'last_name' => 'Hamdy',
            'username' => 'customer',
            'email' => 'abdullahhamdy@email.com',
            'email_verified_at' => now(),
            'mobile' => '01000465713',
            'password' => bcrypt('123123123'),
            'status' => 1,
            'remember_token' => Str::random(10),
        ]);
        $customer->assignRole($customerRole);

        // Create random customers
        for ($i = 0; $i < 20; $i++) {
            $randCustomer = User::create([
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'username' => $faker->userName,
                'email' => $faker->unique()->safeEmail,
                'email_verified_at' => now(),
                'mobile' => '0100046' . $faker->numberBetween(1000000, 9999999),
                'password' => bcrypt('123123123'),
                'status' => 1,
                'remember_token' => Str::random(10),
            ]);
            $randCustomer->assignRole($customerRole);
        }

        // Permissions
        $actions = ['عرض', 'إنشاء', 'تعديل', 'حذف'];

        // 1. Permissions for "المنتجات"
        foreach ($actions as $action) {
            $perm = Permission::create(['name' => $action . ' المنتجات']);
            $adminRole->givePermissionTo($perm);
            $customerRole->givePermissionTo($perm); // give to customers
        }

        // 2. Permissions for "أوامر التصنيع"
        foreach ($actions as $action) {
            $perm = Permission::create(['name' => $action . ' أوامر التصنيع']);
            $adminRole->givePermissionTo($perm);
            $supervisorRole->givePermissionTo($perm); // give to supervisors
        }
        foreach ($actions as $action) {
            $perm = Permission::create(['name' => $action . ' الأدوار']);
            $adminRole->givePermissionTo($perm);
        }
    }
}
