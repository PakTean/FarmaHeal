<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit Kategori</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <nav class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center">
                <a href="/" class="text-2xl font-bold text-green-600">🏥 FarmaHeal</a>
                <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-blue-600 ml-8">← Kembali</a>
            </div>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Edit Kategori</h1>

        <form action="{{ route('categories.update', $category) }}" method="POST" class="bg-white rounded-lg shadow-lg p-8">
            @csrf
            @method('PATCH')

            <div class="space-y-6">
                <!-- Nama Kategori -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nama Kategori *</label>
                    <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required value="{{ old('name', $category->name) }}">
                    @error('name')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Slug -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Slug *</label>
                    <input type="text" name="slug" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required value="{{ old('slug', $category->slug) }}">
                    @error('slug')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Icon -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Icon</label>
                    <input type="text" name="icon" placeholder="Contoh: 💊, 🤧, 🔄" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" value="{{ old('icon', $category->icon) }}">
                    @error('icon')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('categories.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Update Kategori</button>
            </div>
        </form>
    </div>
</body>
</html>
