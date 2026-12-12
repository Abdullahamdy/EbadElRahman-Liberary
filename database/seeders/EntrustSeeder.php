<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class EntrustSeeder extends Seeder
{
    public function run()
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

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
                'username' => $faker->unique()->userName,
                'email' => $faker->unique()->safeEmail,
                'email_verified_at' => now(),
                'mobile' => '0100046' . $faker->numberBetween(1000000, 9999999),
                'password' => bcrypt('123123123'),
                'status' => 1,
                'remember_token' => Str::random(10),
            ]);
            $randCustomer->assignRole($customerRole);
        }

        // Route-mapped Permissions
        $modules = [
            'الأصناف' => [
                'عرض' => 'admin.product_categories.index',
                'إنشاء' => 'admin.product_categories.create',
                'تعديل' => 'admin.product_categories.edit',
                'حذف' => 'admin.product_categories.destroy',
            ],
            'المنتجات' => [
                'عرض' => 'admin.products.index',
                'إنشاء' => 'admin.products.create',
                'تعديل' => 'admin.products.edit',
                'حذف' => 'admin.products.destroy',
            ],
            'أوامر التصنيع' => [
                'عرض' => 'admin.manufacturing-order.index',
                'إنشاء' => 'admin.manufacturing-order.create',
                'تعديل' => 'admin.manufacturing-order.edit',
                'حذف' => 'admin.manufacturing-order.destroy',
            ],
            'الأدوار' => [
                'عرض' => 'admin.roles.index',
                'إنشاء' => 'admin.roles.create',
                'تعديل' => 'admin.roles.edit',
                'حذف' => 'admin.roles.destroy',
            ],
        ];

        foreach ($modules as $moduleLabel => $actions) {
            foreach ($actions as $action => $routeName) {
                $permName = $action . ' ' . $moduleLabel;
                $perm = Permission::create([
                    'name' => $permName,
                    'display_name' => $permName,
                    'language' => 'ar',
                    'for' => $routeName,
                    'guard_name' => 'web',
                ]);

                $adminRole->givePermissionTo($perm);

                if (in_array($moduleLabel, ['الأصناف', 'المنتجات', 'أوامر التصنيع'], true)) {
                    $supervisorRole->givePermissionTo($perm);
                }

                if ($action === 'عرض' && in_array($moduleLabel, ['الأصناف', 'المنتجات'], true)) {
                    $customerRole->givePermissionTo($perm);
                }
            }
        }
    }
}
