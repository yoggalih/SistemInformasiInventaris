<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ruangan;

class RuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $ruanganList = [
            'PTIP',
            'ORTA',
            'Panitera Pengganti',
            'Ruang Rapat',
            'Ruang Keuangan',
            'Ruang Hakim',
            'Ruang Umum',
            'Ruang Wakil Ketua',
            'Ruang Ketua',
            'Ruang Sidang 1',
            'Ruang Sidang 2',
            'Ruang Sidang 3',
            'Ruang Sidang Anak',
            'Ruang Dokumen',
            'Ruang Sekretariat',
            'Ruang Pidana',
            'Ruang Perdata',
            'Ruang PTSP',
            'Lobby Depan',
            'Ruang Panitera',
            'Ruang Server'
        ];

        foreach ($ruanganList as $namaRuangan) {
            Ruangan::create(['nama_ruangan' => $namaRuangan]);
        }
    }
}
