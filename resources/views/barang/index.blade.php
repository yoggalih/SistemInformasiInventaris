@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Data Barang</h1>

<table class="min-w-full bg-white shadow rounded-lg">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="py-2 px-4">Nama Barang</th>
            <th class="py-2 px-4">Kondisi</th>
            <th class="py-2 px-4">Ruangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($barang as $item)
        <tr class="border-t">
            <td class="py-2 px-4">{{ $item->nama_barang }}</td>
            <td class="py-2 px-4">{{ $item->kondisi }}</td>
            <td class="py-2 px-4">{{ $item->ruangan->nama_ruangan ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
