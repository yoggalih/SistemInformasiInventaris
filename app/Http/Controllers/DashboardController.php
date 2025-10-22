<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\Barang;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua ruangan dengan barang-barangnya
        $ruangans = Ruangan::with('barangs')->get();

        // Hitung jumlah dan kondisi tiap ruangan
        $data = $ruangans->map(function ($ruangan) {
            $totalBarang = $ruangan->barangs->count();
            $rusak = $ruangan->barangs->where('kondisi', 'Rusak')->count();
            $baik = $ruangan->barangs->where('kondisi', 'Baik')->count();

            if ($totalBarang === 0) {
                $keterangan = 'Belum ada barang';
            } elseif ($rusak === 0) {
                $keterangan = 'Semua Baik';
            } else {
                $keterangan = "Ada $rusak Rusak";
            }

            return [
                'nama_ruangan' => $ruangan->nama_ruangan,
                'total_barang' => $totalBarang,
                'baik' => $baik,
                'rusak' => $rusak,
                'keterangan' => $keterangan,
            ];
        });

        return view('dashboard', compact('data'));
    }
}
