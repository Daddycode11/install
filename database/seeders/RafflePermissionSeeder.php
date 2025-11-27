<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RafflePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'admin.raffle.index',
            'admin.raffle.create',
            'admin.raffle.store',
            'admin.raffle.edit',
            'admin.raffle.update',
            'admin.raffle.delete',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $adminRole = Role::where('name', 'Admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($permissions);
        } else {
            echo "⚠️ Admin role not found.\n";
        }

        echo "✅ Raffle permissions seeded successfully.\n";
    }
}
