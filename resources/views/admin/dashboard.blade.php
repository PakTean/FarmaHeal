<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FarmaHeal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white shadow-md w-full">
        <div class="max-w-7xl mx-auto px-4 py-4 w-full">
            <div class="flex items-center justify-between">
                <a href="/" class="text-2xl font-bold text-green-600">🏥 FarmaHeal</a>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('admin.products.index') }}" class="text-gray-700 hover:text-blue-600">Produk</a>
                    <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-blue-600">Kategori</a>
                    <a href="{{ route('dashboard') }}" class="text-gray-700 font-semibold text-blue-600">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8 w-full">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
            <p class="text-gray-600 mt-2">Selamat datang kembali, {{ auth()->user()->name }}!</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Products -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center">
                <div class="bg-blue-100 text-blue-600 p-4 rounded-lg text-3xl mr-4">💊</div>
                <div>
                    <div class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Total Produk</div>
                    <div class="text-3xl font-bold text-gray-900 mt-1">{{ $totalProducts }}</div>
                </div>
            </div>
            
            <!-- Total Categories -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center">
                <div class="bg-green-100 text-green-600 p-4 rounded-lg text-3xl mr-4">🗂️</div>
                <div>
                    <div class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Kategori</div>
                    <div class="text-3xl font-bold text-gray-900 mt-1">{{ $totalCategories }}</div>
                </div>
            </div>

            <!-- Total Users -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center">
                <div class="bg-purple-100 text-purple-600 p-4 rounded-lg text-3xl mr-4">👥</div>
                <div>
                    <div class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Pengguna</div>
                    <div class="text-3xl font-bold text-gray-900 mt-1">{{ $totalUsers }}</div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h2 class="text-lg font-bold text-gray-800">Produk Terbaru</h2>
                <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Lihat Semua &rarr;</a>
            </div>
            <div class="p-0">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-gray-100">
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wide">Produk</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kategori</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wide">Harga</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wide">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($latestProducts as $product)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-gray-800">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $product->needs_prescription ? 'Butuh Resep' : 'Bebas' }}</div>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-600">{{ $product->category->name }}</td>
                                <td class="py-4 px-6 text-sm font-semibold text-gray-800">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="py-4 px-6">
                                    @if($product->stock > 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ $product->stock }} Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-500">
                                    Belum ada produk yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
