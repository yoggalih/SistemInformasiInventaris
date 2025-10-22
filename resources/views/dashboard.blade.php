@extends('layouts.app')

@section('content')
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Dashboard Inventaris</h1>

        <table class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-4 py-2">Nama Ruangan</th>
                    <th class="px-4 py-2">Total Barang</th>
                    <th class="px-4 py-2">Baik</th>
                    <th class="px-4 py-2">Rusak</th>
                    <th class="px-4 py-2">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $ruangan)
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-2 font-semibold">{{ $ruangan['nama_ruangan'] }}</td>
                        <td class="px-4 py-2">{{ $ruangan['total_barang'] }}</td>
                        <td class="px-4 py-2 text-green-600">{{ $ruangan['baik'] }}</td>
                        <td class="px-4 py-2 text-red-500">{{ $ruangan['rusak'] }}</td>
                        <td class="px-4 py-2">
                            @if ($ruangan['rusak'] > 0)
                                <span class="text-red-500 font-medium">{{ $ruangan['keterangan'] }}</span>
                            @else
                                <span class="text-green-600 font-medium">{{ $ruangan['keterangan'] }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
