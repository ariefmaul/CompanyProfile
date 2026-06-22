<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CompanyProfile;
use App\Models\ContactSetting;
use App\Models\SeoSetting;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage-dashboard',
            'manage-company-profile',
            'manage-contact',
            'manage-settings',
            'manage-seo',
            'manage-visions',
            'manage-missions',
            'manage-histories',
            'manage-logo-philosophy',
            'manage-products',
            'manage-services',
            'manage-portfolios',
            'manage-team',
            'manage-testimonials',
            'manage-media',
            'manage-users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $superAdmin = Role::query()->firstOrCreate([
            'name' => 'super-admin',
            'guard_name' => 'web',
        ]);

        $contentAdmin = Role::query()->firstOrCreate([
            'name' => 'admin-content',
            'guard_name' => 'web',
        ]);

        $superAdmin->syncPermissions($permissions);
        $contentAdmin->syncPermissions(array_diff($permissions, ['manage-users']));

        $superUser = User::firstOrCreate(
            ['email' => 'admin@joanna.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );

        $superUser->assignRole($superAdmin);

        $contentUser = User::firstOrCreate(
            ['email' => 'content@joanna.test'],
            [
                'name' => 'Content Admin',
                'password' => Hash::make('password'),
            ]
        );

        $contentUser->assignRole($contentAdmin);

        CompanyProfile::firstOrCreate([], []);
        ContactSetting::firstOrCreate([], []);
        Setting::firstOrCreate([
            'key' => 'global',
        ], []);
        SeoSetting::firstOrCreate([
            'page_key' => 'global',
        ], []);
    }
}
