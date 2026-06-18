<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('layanans')->insert([
            'kode_layanan' => 'A',
            'nama_layanan' => 'Pelayanan',
        ]);

        DB::table('layanans')->insert([
            'kode_layanan' => 'B',
            'nama_layanan' => 'Konsultasi',
        ]);

        DB::table('layanans')->insert([
            'kode_layanan' => 'C',
            'nama_layanan' => 'Layanan Mandiri',
        ]);
    }
}
