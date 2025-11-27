<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AuctionPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // List all permissions for Auction Module
        $permissions = [
            'admin.auction.index',
            'admin.auction.create',
            'admin.auction.store',
            'admin.auction.edit',
            'admin.auction.update',
            'admin.auction.delete',
        ];
 $permissions = [
            'admin.raffle.index',
            'admin.raffle.create',
            'admin.raffle.store',
            'admin.raffle.edit',
            'admin.raffle.update', // <- included update
            'admin.raffle.delete',
        ];
        $permissions = [
    'admin.ewallet.index',
    'admin.ewallet.create',
    'admin.ewallet.store',
    'admin.ewallet.edit',
    'admin.ewallet.update',
    'admin.ewallet.delete',
    'admin.ewallet.topup',       // if you have a top-up action
    'admin.ewallet.withdraw',    // if you have a withdraw action
];
        // Create permissions if not existing
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(
                ['name' => $perm, 'guard_name' => 'web']
            );
        }

        // Assign to Admin Role
        $adminRole = Role::where('name', 'Admin')->first();

        if ($adminRole) {
            $adminRole->givePermissionTo($permissions);
        } else {
            echo "⚠️ Admin role not found. Create Admin role first.\n";
        }

        echo "✅ Auction permissions seeded successfully.\n";
    }
}
