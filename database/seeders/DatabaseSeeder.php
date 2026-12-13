<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            QuyenSeeder::class,
            VaiTroSeeder::class,
            TaiKhoanSeeder::class,
            KhachSanSeeder::class,
        ]);
    }
}
