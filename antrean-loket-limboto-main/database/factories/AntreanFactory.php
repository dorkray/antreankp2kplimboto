<?php

namespace Database\Factories;

use App\Models\Antrean;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Antrean>
 */
class AntreanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Antrean::class;

    public function definition()
    {
        static $number = 1;

        return [
            'nama' => $this->faker->name,
            'nik_atau_npwp' => random_int(100000000000000, 9999999999999999),
            'no_telpon' => $this->faker->phoneNumber,
            'date' => now(),
            'time' => now(),
            'no_urut' => $number++,
            'status' => 'belum dilayani',
            'layanan_id' => random_int(1, 2),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
