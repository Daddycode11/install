<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class EwalletPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define all E-Wallet permissions
        $permissions = [
            'admin.ewallet.index',
            'admin.ewallet.create',
            'admin.ewallet.store',
            'admin.ewallet.edit',
            'admin.ewallet.update',
            'admin.ewallet.delete',
            'admin.ewallet.topup',
            'admin.ewallet.withdraw',
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Assign all permissions to the admin user (ID 1)
        $admin = User::find(1);
        if ($admin) {
            $admin->givePermissionTo($permissions);
        }
    }
}
