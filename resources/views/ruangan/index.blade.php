@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Data Ruangan</h1>

<table class="min-w-full bg-white shadow rounded-lg">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="py-2 px-4">Nama Ruangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($ruangan as $r)
        <tr class="border-t">
            <td class="py-2 px-4">{{ $r->nama_ruangan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
