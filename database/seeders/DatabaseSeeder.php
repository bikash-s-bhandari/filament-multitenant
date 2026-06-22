<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Store;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin user ───────────────────────────────────────────────────────
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Super Admin',
                'password' => bcrypt('admin'),
                'is_admin' => true,
            ]
        );

        // ── Categories (admin creates these) ─────────────────────────────────
        $categories = [
            ['name' => 'Electronics',   'icon' => 'heroicon-o-cpu-chip'],
            ['name' => 'Clothing',      'icon' => 'heroicon-o-shopping-bag'],
            ['name' => 'Books',         'icon' => 'heroicon-o-book-open'],
            ['name' => 'Home & Garden', 'icon' => 'heroicon-o-home'],
            ['name' => 'Sports',        'icon' => 'heroicon-o-trophy'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                ['name' => $cat['name'], 'icon' => $cat['icon'], 'is_active' => true]
            );
        }

        // ── Sample vendor user ───────────────────────────────────────────────
        $vendorUser = User::updateOrCreate(
            ['email' => 'vendor@gmail.com'],
            [
                'name'     => 'Ram Vendor',
                'password' => bcrypt('password'),
                'is_admin' => false,
            ]
        );

        $vendor = Vendor::updateOrCreate(
            ['user_id' => $vendorUser->id],
            [
                'business_name'  => 'Ram Enterprises',
                'business_email' => 'business@ramenterprises.com',
                'phone'          => '9800000000',
                'status'         => 'approved',
            ]
        );

        // ── Sample stores for that vendor ────────────────────────────────────
        Store::updateOrCreate(
            ['slug' => 'ram-electronics'],
            [
                'vendor_id'   => $vendor->id,
                'name'        => 'Ram Electronics',
                'description' => 'Best electronics in town',
                'is_active'   => true,
            ]
        );

        Store::updateOrCreate(
            ['slug' => 'ram-fashion'],
            [
                'vendor_id'   => $vendor->id,
                'name'        => 'Ram Fashion',
                'description' => 'Latest fashion trends',
                'is_active'   => true,
            ]
        );

        $this->command->info('Seeded successfully!');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('Vendor: vendor@example.com / password');
    }
}
