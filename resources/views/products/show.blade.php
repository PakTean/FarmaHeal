<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - FarmaHeal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="/" class="text-2xl font-bold text-green-600">🏥 FarmaHeal</a>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-green-600">← Kembali</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Product Image -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg h-80 flex items-center justify-center text-8xl">
                    💊
                </div>

                <!-- Product Info -->
                <div>
                    <div class="mb-4">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
                        <a href="{{ route('products.byCategory', $product->category->slug) }}" class="text-green-600 hover:text-green-700">
                            📁 {{ $product->category->name }}
                        </a>
                    </div>

                    <div class="text-2xl font-bold text-green-600 mb-4">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    <div class="space-y-2 mb-6">
                        <p class="text-sm text-gray-600">
                            <strong>Stok:</strong> 
                            <span class="{{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }} font-semibold">
                                {{ $product->stock > 0 ? $product->stock . ' tersedia' : 'Habis' }}
                            </span>
                        </p>
                        @if($product->needs_prescription)
                            <p class="text-sm text-red-600 font-semibold">⚠️ Produk ini memerlukan resep dokter</p>
                        @endif
                    </div>

                    <!-- Add to Cart Button -->
                    <button class="w-full bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition mb-4" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        {{ $product->stock > 0 ? '🛒 Beli Sekarang' : 'Stok Habis' }}
                    </button>

                    <button class="w-full bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                        ❤️ Simpan
                    </button>
                </div>
            </div>

            <!-- Product Details -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-3 border-b pb-2">📝 Deskripsi</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-3 border-b pb-2">🏥 Indikasi (Kegunaan)</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->indication }}</p>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-3 border-b pb-2">🧪 Komposisi</h3>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $product->composition }}</p>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-3 border-b pb-2">💊 Dosis Pemakaian</h3>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $product->dosage }}</p>
                </div>

                <div class="md:col-span-2">
                    <h3 class="text-lg font-bold mb-3 border-b pb-2">⚠️ Efek Samping</h3>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $product->side_effects }}</p>
                </div>
            </div>

            <!-- Related Products -->
            @if($relatedProducts->isNotEmpty())
                <div class="mt-12 border-t pt-8">
                    <h3 class="text-2xl font-bold mb-6">Produk Terkait</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($relatedProducts as $related)
                            <a href="{{ route('products.show', $related->slug) }}" class="bg-gray-100 rounded-lg p-4 hover:shadow-lg transition">
                                <div class="bg-gradient-to-br from-green-500 to-green-600 h-24 rounded flex items-center justify-center text-3xl mb-3">
                                    💊
                                </div>
                                <h4 class="font-semibold text-gray-800 truncate">{{ $related->name }}</h4>
                                <p class="text-green-600 font-bold">Rp{{ number_format($related->price, 0, ',', '.') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-8 text-center">
            <p>&copy; 2026 FarmaHeal. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>
</html>
