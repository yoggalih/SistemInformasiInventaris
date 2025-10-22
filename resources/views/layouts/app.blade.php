<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris PN Klaten</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <div class="w-64 bg-blue-900 text-white min-h-screen p-4">
        <h2 class="text-2xl font-bold mb-6">Inventaris PN Klaten</h2>
        <ul class="space-y-3">
            <li><a href="{{ route('dashboard') }}" class="block hover:bg-blue-700 p-2 rounded">Dashboard</a></li>
            <li><a href="{{ route('barang.index') }}" class="block hover:bg-blue-700 p-2 rounded">Data Barang</a></li>
            <li><a href="{{ route('ruangan.index') }}" class="block hover:bg-blue-700 p-2 rounded">Data Ruangan</a></li>
        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="flex-1 p-8">
        @yield('content')
    </div>
</body>
</html>
