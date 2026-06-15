<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call(\Praktika\Orders\Database\Seeders\OrderStatusSeeder::class);
// ivedame vartotojus
        DB::table('users')->insertOrIgnore([
            ['id' => 1,'name' => 'Jonas Jonaitis','email' => 'jonas@gmail.com','password' => bcrypt('password'),'created_at' => now(),'updated_at' => now()],
            ['id' => 2,'name' => 'Petras Petraitis','email' => 'petras@gmail.com','password' => bcrypt('password'),'created_at' => now(),'updated_at' => now()],
        ]);

        // ivedame produktus
        DB::table('products')->insertOrIgnore([
            ['name' => 'Saldainiai Pergalė', 'price' => 9.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sportinės Kelnės Adidas', 'price' => 45.50, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vandens Gertuvė', 'price' => 12.00, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
