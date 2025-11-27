<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class AdminPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // All Wallet permissions
        $walletPermissions = [
            'admin.ewallet.index',
            'admin.ewallet.create',
            'admin.ewallet.store',
            'admin.ewallet.edit',
            'admin.ewallet.update',
            'admin.ewallet.delete',
            'admin.ewallet.topup',
            'admin.ewallet.withdraw',
        ];

        // All Auction permissions
        $auctionPermissions = [
            'admin.auction.index',
            'admin.auction.create',
            'admin.auction.store',
            'admin.auction.edit',
            'admin.auction.update',
            'admin.auction.delete',
        ];

        // All Raffle permissions
        $rafflePermissions = [
            'admin.raffle.index',
            'admin.raffle.create',
            'admin.raffle.store',
            'admin.raffle.edit',
            'admin.raffle.update',
            'admin.raffle.delete',
        ];

        // Combine all permissions
        $allPermissions = array_merge($walletPermissions, $auctionPermissions, $rafflePermissions);

        // Create permissions if they do not exist
        foreach ($allPermissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Assign all permissions to admin user (ID 1)
        $admin = User::find(1);
        if ($admin) {
            $admin->givePermissionTo($allPermissions);
        }
    }
}
