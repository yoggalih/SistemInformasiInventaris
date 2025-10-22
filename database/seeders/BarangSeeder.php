<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Ruangan;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        if (Ruangan::count() == 0) {
            $this->command->info('Ruangan table is empty. Seeding Ruangan first...');
            $this->call(RuanganSeeder::class);
        }

        Barang::factory()->count(50)->create();
    }
}
