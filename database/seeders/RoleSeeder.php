<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->createPermissions();

        $this->createAdminRole();
        $this->createStaffRole();
        $this->createPartnerRole();
    }

    private function createPermissions(): void
    {
        $permissions = [
            // Users
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Groups
            'view groups',
            'create groups',
            'edit groups',
            'delete groups',

            // Organization
            'view organization',
            'create organization',
            'edit organization',
            'delete organization',

            // Sticky Notes (News)
            'view news',
            'create news',
            'edit news',
            'delete news',

            // Sticky Notes (Notes)
            'view notes',
            'create notes',
            'edit notes',
            'delete notes',
            'publish sticky notes',

            // Webshop (Orders)
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',

            // Webshop (Products)
            'view products',
            'create products',
            'edit products',
            'delete products',

            // Forum (Categories)
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            // Forum (Threads)
            'view threads',
            'create threads',
            'edit threads',
            'delete threads',
            'publish threads',

            // Forum (Posts)
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',

            // Files & Folders
            'view folders',
            'create folders',
            'edit folders',
            'delete folders',
            'view files',
            'create files',
            'edit files',
            'delete files',

            // Calendar & Events
            'view calendar',
            'create calendar',
            'edit calendar',
            'delete calendar',
            'view events',
            'create events',
            'edit events',
            'delete events',

            // ERP Data
            'view erp data',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::updateOrCreate([
                'name' => $permission,
            ]);
        }
    }

    private function createAdminRole(): void
    {
        $role = \Spatie\Permission\Models\Role::updateOrCreate([
            'name' => 'admin',
        ]);

        $role->syncPermissions(\Spatie\Permission\Models\Permission::all());
    }

    private function createStaffRole(): void
    {
        $role = \Spatie\Permission\Models\Role::updateOrCreate([
            'name' => 'staff',
        ]);

        $role->syncPermissions([
            // Users
            'view users',
            'create users',
            'edit users',

            // Groups
            'view groups',
            'create groups',
            'edit groups',

            // Organization
            'view organization',
            'create organization',
            'edit organization',

            // Sticky Notes (News)
            'view news',
            'create news',
            'edit news',
            'delete news',

            // Sticky Notes (Notes)
            'view notes',
            'create notes',
            'edit notes',
            'delete notes',

            // Webshop (Orders)
            'view orders',
            'create orders',
            'edit orders',

            // Webshop (Products)
            'view products',
            'create products',
            'edit products',

            // Forum (Threads)
            'view threads',
            'create threads',
            'edit threads',
            'delete threads',
            'publish threads',

            // Forum (Posts)
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',

            // Files & Folders
            'view folders',
            'create folders',
            'edit folders',
            'delete folders',
            'view files',
            'create files',
            'edit files',
            'delete files',

            // Calendar & Events
            'view calendar',
            'create calendar',
            'edit calendar',
            'delete calendar',
            'view events',
            'create events',
            'edit events',
            'delete events',

            // ERP Data
            'view erp data',
        ]);
    }

    private function createPartnerRole(): void
    {
        $role = \Spatie\Permission\Models\Role::updateOrCreate([
            'name' => 'partner',
        ]);

        $role->syncPermissions([
            // Sticky Notes (News)
            'view news',

            // Sticky Notes (Notes)
            'view notes',
            'create notes',
            'edit notes',
            'delete notes',

            // Webshop (Orders)
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',

            // Webshop (Products)
            'view products',

            // Forum (Threads)
            'view threads',
            'create threads',
            'edit threads',
            'delete threads',

            // Forum (Posts)
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',

            // Files & Folders
            'view folders',
            'create folders',
            'edit folders',
            'delete folders',
            'view files',
            'create files',
            'edit files',
            'delete files',

            // Calendar & Events
            'view calendar',
            'view events',
            'create events',
            'edit events',
            'delete events',
        ]);
    }
}
