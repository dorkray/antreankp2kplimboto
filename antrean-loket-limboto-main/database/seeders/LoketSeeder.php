<?php

namespace Database\Seeders;

use App\Models\Loket;
use Illuminate\Database\Seeder;

class LoketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Loket::updateOrInsert(
            ['id' => 1],
            ['nama_loket' => '1']
        );
        Loket::updateOrInsert(
            ['id' => 2],
            ['nama_loket' => '2']
        );
        Loket::updateOrInsert(
            ['id' => 3],
            ['nama_loket' => '3']
        );
    }
}
