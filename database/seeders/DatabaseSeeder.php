<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // استدعاء Seeders مخصصة
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        // إنشاء مستخدم تجريبي
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            // يمكنك إضافة password إن أردت: 'password' => bcrypt('password')
        ]);
    }
}
