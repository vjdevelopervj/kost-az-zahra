<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $this->call(AdminTableSeeder::class);
        $this->call(BookingTableSeeder::class);
        $this->call(KamarTableSeeder::class);
        $this->call(PembayaranTableSeeder::class);
        $this->call(PenyewaTableSeeder::class);
    }
}
