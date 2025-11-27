<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Core System Seeders
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(CurrencySeeder::class);
        $this->call(GeneraleSettingSeeder::class);
        $this->call(LegalPageSeeder::class);
        $this->call(PaymentGatewaySeeder::class);
        $this->call(SocialLinkSeeder::class);
        $this->call(ThemeColorSeeder::class);
        $this->call(SocialAuthSeeder::class);
        $this->call(VerifyManageSeeder::class);
        $this->call(PageSeeder::class);
        $this->call(MenuSeeder::class);
        $this->call(CountrySeeder::class);
        $this->call(FooterSeeder::class);

        // 👉 Add Auction Permissions Seeder
        $this->call(AuctionPermissionSeeder::class);

        // Local Environment Demo Data
        if (app()->environment('local')) {
            $this->call(UserSeeder::class);
            $this->call(CustomerSeeder::class);
            $this->call(RiderSeeder::class);
            $this->call(ShopSeeder::class);
            $this->call(CategorySeeder::class);
            $this->call(BrandSeeder::class);
            $this->call(SizeSeeder::class);
            $this->call(ColorSeeder::class);
            $this->call(UnitSeeder::class);
            $this->call(ProductSeeder::class);
            $this->call(BannerSeeder::class);
            $this->call(CouponSeeder::class);
            $this->call(AddressSeeder::class);
            $this->call(OrderSeeder::class);
            $this->call(ReviewSeeder::class);
            $this->call(FavoriteSeeder::class);
            $this->call(BlogSeeder::class);
            $this->call(RootAdminShopSeeder::class);
            $this->call(RafflePermissionSeeder::class);
            $this->call(AuctionPermissionSeeder::class);
        }

        // Wallet Seeder (Always)
        $this->call(WalletSeeder::class);

        // Console Output
        $this->command->info('Database seeded successfully');

        // Clear Cache
        Artisan::call('cache:clear');

        // User Info Display
        $this->userInfo();
    }

    private function userInfo()
    {
        $this->command->line('');
        $this->command->info('Root user created:');
        $this->command->warn('- Email: root@readyecommerce.com');
        $this->command->warn('- Password: secret');
        $this->command->line('');

        if (app()->environment('local')) {
            $this->command->info('Demo Shop created:');
            $this->command->warn('- Email: shop@readyecommerce.com');
            $this->command->warn('- Password: secret');

            $this->command->info('Rider created:');
            $this->command->warn('- Email: rider@readyecommerce.com');
            $this->command->warn('- Password: secret');
        }
    }
}
