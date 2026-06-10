<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manajemen Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <nav class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="/" class="text-2xl font-bold text-green-600">🏥 FarmaHeal</a>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('admin.products.index') }}" class="text-gray-700 font-semibold text-blue-600">Produk</a>
                    <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-blue-600">Kategori</a>
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Manajemen Produk</h1>
            <a href="{{ route('products.create') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
                ➕ Tambah Produk
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            @if($products->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-gray-500">Belum ada produk. <a href="{{ route('products.create') }}" class="text-blue-600">Tambah sekarang</a></p>
                </div>
            @else
                <table class="w-full">
                    <thead class="bg-gray-200 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Nama Produk</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Kategori</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Harga</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Stok</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Resep</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $product->name }}</td>
                                <td class="px-6 py-3">{{ $product->category->name }}</td>
                                <td class="px-6 py-3">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-3 py-1 {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-full text-sm">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="px-6 py-3">
                                    @if($product->needs_prescription)
                                        <span class="text-red-600 font-semibold">Ya</span>
                                    @else
                                        <span class="text-green-600">Tidak</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-center space-x-2">
                                    <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800">✏️ Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">🗑️ Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        @if($products->hasPages())
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</body>
</html>
