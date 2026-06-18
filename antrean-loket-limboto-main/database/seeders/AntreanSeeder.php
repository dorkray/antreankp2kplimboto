<?php

namespace Database\Seeders;

use App\Models\Antrean;
use Illuminate\Database\Seeder;

class AntreanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Antrean::factory()->count(50)->create();
    }
}
