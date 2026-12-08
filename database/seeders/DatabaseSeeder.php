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

        // Generate masing-masing 20 data faker
        DyesthaItem::factory(20)->create();
        SkincareEka::factory(20)->create();
        KeuanganGede::factory(20)->create();
    }
}