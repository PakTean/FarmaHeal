<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manajemen Kategori</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <nav class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="/" class="text-2xl font-bold text-green-600">🏥 FarmaHeal</a>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('admin.products.index') }}" class="text-gray-700 hover:text-blue-600">Produk</a>
                    <a href="{{ route('categories.index') }}" class="text-gray-700 font-semibold text-blue-600">Kategori</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Manajemen Kategori</h1>
            <a href="{{ route('categories.create') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
                ➕ Tambah Kategori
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
            @if($categories->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-gray-500">Belum ada kategori. <a href="{{ route('categories.create') }}" class="text-blue-600">Buat sekarang</a></p>
                </div>
            @else
                <table class="w-full">
                    <thead class="bg-gray-200 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Nama Kategori</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Slug</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Icon</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Produk</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $category->name }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $category->slug }}</td>
                                <td class="px-6 py-3">{{ $category->icon }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                        {{ $category->products_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-center space-x-2">
                                    <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800">✏️ Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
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

        @if($categories->hasPages())
            <div class="mt-8">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</body>
</html>
