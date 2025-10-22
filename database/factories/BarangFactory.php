<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ruangan;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Barang>
 */
class BarangFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $alatList = ['Monitor', 'Keyboard', 'Mouse', 'Router', 'Printer', 'Scanner'];
        $kondisiList = ['Baik', 'Rusak'];
        $ruangan = Ruangan::inRandomOrder()->first();

        return [
            'nama_barang' => $this->faker->randomElement($alatList),
            'kondisi' => $this->faker->randomElement($kondisiList),
            'ruangan_id' => $ruangan ? $ruangan->id : null,
        ];
    }
}
