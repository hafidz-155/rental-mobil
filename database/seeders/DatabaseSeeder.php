<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Brand;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create specific Roles
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->superadmin()->create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Customer User',
            'email' => 'user@user.com',
            'role' => 'customer',
            'password' => bcrypt('password'),
        ]);

        // 2. Create 15 Customer Users
        User::factory(15)->create();

        // 3. Create Brands
        $brands = Brand::factory(5)->create();

        // 4. Create Cars (linked to existing brands)
        $cars = Car::factory(20)->recycle($brands)->create();

        // 5. Create Bookings (linked to existing users and cars)
        Booking::factory(30)->recycle($cars)->recycle(User::all())->create();
        
        // Output confirmation
        $this->command->info('Database seeded with Users, Brands, Cars, and Bookings!');
    }
}
