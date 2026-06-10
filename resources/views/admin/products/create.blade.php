<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Tambah Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <nav class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center">
                <a href="/" class="text-2xl font-bold text-green-600">🏥 FarmaHeal</a>
                <a href="{{ route('admin.products.index') }}" class="text-gray-700 hover:text-blue-600 ml-8">← Kembali</a>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Tambah Produk Baru</h1>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kategori -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">Kategori *</label>
                    <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Nama Produk -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nama Produk *</label>
                    <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required value="{{ old('name') }}">
                    @error('name')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Slug -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Slug *</label>
                    <input type="text" name="slug" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required value="{{ old('slug') }}">
                    @error('slug')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Harga *</label>
                    <input type="number" name="price" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required value="{{ old('price') }}">
                    @error('price')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Stok *</label>
                    <input type="number" name="stock" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required value="{{ old('stock', 0) }}">
                    @error('stock')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('description') }}</textarea>
                    @error('description')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Indikasi -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">Indikasi (Kegunaan)</label>
                    <textarea name="indication" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('indication') }}</textarea>
                    @error('indication')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Komposisi -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">Komposisi</label>
                    <textarea name="composition" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('composition') }}</textarea>
                    @error('composition')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Dosis -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">Dosis Pemakaian</label>
                    <textarea name="dosage" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('dosage') }}</textarea>
                    @error('dosage')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Efek Samping -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">Efek Samping</label>
                    <textarea name="side_effects" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('side_effects') }}</textarea>
                    @error('side_effects')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Image -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">Gambar Produk (Upload File)</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <div class="mt-3 mb-2 text-sm text-gray-500 font-bold uppercase tracking-wide">ATAU DARI INTERNET</div>
                    <label class="block text-gray-700 font-semibold mb-2">Link/URL Gambar</label>
                    <input type="url" name="image_url" placeholder="https://contoh.com/gambar-obat.jpg" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan kolom upload file di atas jika menggunakan link internet.</p>
                    @error('image')<span class="text-red-600 text-sm block mt-1">{{ $message }}</span>@enderror
                    @error('image_url')<span class="text-red-600 text-sm block mt-1">{{ $message }}</span>@enderror
                </div>

                <!-- Butuh Resep -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="needs_prescription" value="1" class="rounded" {{ old('needs_prescription') ? 'checked' : '' }}>
                        <span class="ml-2 text-gray-700">Butuh Resep Dokter</span>
                    </label>
                    @error('needs_prescription')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Simpan Produk</button>
            </div>
        </form>
    </div>
    <script>
        document.querySelector('input[name="name"]').addEventListener('input', function(e) {
            let title = e.target.value;
            let slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
            document.querySelector('input[name="slug"]').value = slug;
        });
    </script>
</body>
</html>
