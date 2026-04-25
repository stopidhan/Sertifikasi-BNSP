<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Sistem Inventori Elektronik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <h1 class="text-xl font-semibold text-gray-900">
                        <i class="fas fa-boxes text-blue-600 mr-2"></i>Sistem Inventori Elektronik
                    </h1>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Breadcrumb -->
            <div class="mb-6 flex items-center text-sm text-gray-600">
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                    <i class="fas fa-arrow-left mr-1"></i>Kembali ke Produk
                </a>
            </div>

            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Edit Produk</h2>
                <p class="text-gray-600">Ubah informasi produk #{{ $product->id }} - {{ $product->product_name }}</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-lg shadow p-6 md:p-8">
                <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Product ID (Display Only) -->
                    <div class="p-4 bg-gray-100 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>ID Produk:</strong> {{ $product->id }}
                        </p>
                    </div>

                    <!-- Product Name -->
                    <div>
                        <label for="product_name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag text-blue-600 mr-2"></i>Nama Produk <span class="text-red-600">*</span>
                        </label>
                        <input type="text" id="product_name" name="product_name"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('product_name') border-red-500 @enderror"
                            placeholder="Contoh: Laptop Gaming ASUS ROG"
                            value="{{ old('product_name', $product->product_name) }}" required>
                        @error('product_name')
                            <p class="text-red-600 text-sm mt-1">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left text-blue-600 mr-2"></i>Deskripsi
                        </label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                            placeholder="Deskripsikan fitur dan spesifikasi produk...">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Bidang ini opsional</p>
                    </div>

                    <!-- Price and Stock Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Price -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-dollar-sign text-green-600 mr-2"></i>Harga <span
                                    class="text-red-600">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-2 text-gray-500">Rp</span>
                                <input type="number" id="price" name="price" step="0.01" min="0"
                                    max="999999.99"
                                    class="w-full px-4 py-2 pl-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('price') border-red-500 @enderror"
                                    placeholder="0.00" value="{{ old('price', $product->price) }}" required>
                            </div>
                            @error('price')
                                <p class="text-red-600 text-sm mt-1">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Stock -->
                        <div>
                            <label for="stock" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-warehouse text-orange-600 mr-2"></i>Stok <span
                                    class="text-red-600">*</span>
                            </label>
                            <input type="number" id="stock" name="stock" min="0" max="999999"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('stock') border-red-500 @enderror"
                                placeholder="0" value="{{ old('stock', $product->stock) }}" required>
                            @error('stock')
                                <p class="text-red-600 text-sm mt-1">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <p class="text-xs text-gray-600 uppercase tracking-wide">Dibuat pada</p>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $product->created_at->format('d/m/Y H:i:s') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 uppercase tracking-wide">Terakhir diperbarui</p>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $product->updated_at->format('d/m/Y H:i:s') }}
                            </p>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-3 pt-6 border-t border-gray-200">
                        <button type="submit"
                            class="flex-1 md:flex-none px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('products.index') }}"
                            class="flex-1 md:flex-none px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-medium text-center">
                            <i class="fas fa-times mr-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
