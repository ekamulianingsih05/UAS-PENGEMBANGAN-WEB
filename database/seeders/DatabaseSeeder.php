<?php

namespace Database\Seeders;

use App\Models\DyesthaItem;
use App\Models\SkincareEka;
use App\Models\KeuanganGede;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Generate masing-masing 100 data faker
        DyesthaItem::factory(100)->create();
        SkincareEka::factory(100)->create();
        KeuanganGede::factory(100)->create();
    }
}