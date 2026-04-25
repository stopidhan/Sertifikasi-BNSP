<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Sistem Inventori Elektronik</title>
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
                    @if (auth()->check())
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-600">
                                <i class="fas fa-user-circle mr-2"></i>{{ auth()->user()->name }}
                                <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                                    {{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}
                                </span>
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">
                                    <i class="fas fa-sign-out-alt mr-1"></i>Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Login</a>
                            <a href="{{ route('register') }}"
                                class="text-sm text-white bg-blue-600 px-3 py-2 rounded hover:bg-blue-700">Register</a>
                        </div>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Manajemen Produk</h2>
                <p class="text-gray-600">Kelola produk elektronik toko Anda</p>
            </div>

            <!-- Flash Messages -->
            @if ($message = Session::get('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-start">
                    <i class="fas fa-check-circle text-green-600 mr-3 mt-0.5"></i>
                    <div>
                        <h3 class="font-medium text-green-900">Berhasil</h3>
                        <p class="text-sm text-green-700">{{ $message }}</p>
                    </div>
                    <button onclick="this.parentElement.style.display='none';"
                        class="ml-auto text-green-600 hover:text-green-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <h3 class="font-medium text-red-900 mb-2">
                        <i class="fas fa-exclamation-circle mr-2"></i>Terjadi Kesalahan
                    </h3>
                    <ul class="text-sm text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Role Information Alert -->
            {{-- @if (auth()->check())
                <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg flex items-start">
                    <i class="fas fa-info-circle text-blue-600 mr-3 mt-0.5"></i>
                    <div>
                        <h3 class="font-medium text-blue-900">
                            Peran: <span
                                class="font-bold">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Pengguna Biasa' }}</span>
                        </h3>
                        <p class="text-sm text-blue-700">
                            @if (auth()->user()->isAdmin())
                                Anda memiliki akses penuh untuk mengelola produk (CRUD).
                            @else
                                Anda hanya dapat melihat dan mengekspor data produk.
                            @endif
                        </p>
                    </div>
                </div>
            @endif --}}

            <!-- Action Bar -->
            <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-start md:items-center">
                <!-- Export Section with Date Picker -->
                <div class="flex flex-col sm:flex-row gap-3 flex-1">
                    @if (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('products.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-plus mr-2"></i>Tambah Produk Baru
                        </a>

                        <!-- Export Date Picker Form -->
                        <form method="GET" class="flex gap-2 items-center">
                            <input type="hidden" name="search" value="{{ $search }}">
                            <input type="date" name="date" id="exportDate"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                            <a href="{{ route('products.export-excel') }}"
                                onclick="return submitExportForm(event, '{{ route('products.export-excel') }}')"
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition"
                                title="Export ke Excel">
                                <i class="fas fa-file-excel mr-2"></i>Excel
                            </a>
                            <a href="{{ route('products.export-pdf') }}"
                                onclick="return submitExportForm(event, '{{ route('products.export-pdf') }}')"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition"
                                title="Export ke PDF">
                                <i class="fas fa-file-pdf mr-2"></i>PDF
                            </a>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Search Bar -->
            <div class="mb-6">
                <form method="GET" action="{{ route('products.index') }}" class="flex gap-2">
                    <div class="flex-1 relative">
                        <input type="text" name="search" placeholder="Cari nama produk atau deskripsi..."
                            value="{{ $search }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    @if ($search)
                        <a href="{{ route('products.index') }}"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if ($products->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b border-gray-200">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'id', 'direction' => $sortBy === 'id' && $sortDirection === 'asc' ? 'desc' : 'asc'])) }}"
                                            class="hover:text-blue-600 flex items-center">
                                            ID
                                            @if ($sortBy === 'id')
                                                <i
                                                    class="fas fa-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1 text-blue-600"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'product_name', 'direction' => $sortBy === 'product_name' && $sortDirection === 'asc' ? 'desc' : 'asc'])) }}"
                                            class="hover:text-blue-600 flex items-center">
                                            Nama Produk
                                            @if ($sortBy === 'product_name')
                                                <i
                                                    class="fas fa-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1 text-blue-600"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        Deskripsi
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price', 'direction' => $sortBy === 'price' && $sortDirection === 'asc' ? 'desc' : 'asc'])) }}"
                                            class="hover:text-blue-600 flex items-center">
                                            Harga
                                            @if ($sortBy === 'price')
                                                <i
                                                    class="fas fa-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1 text-blue-600"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'stock', 'direction' => $sortBy === 'stock' && $sortDirection === 'asc' ? 'desc' : 'asc'])) }}"
                                            class="hover:text-blue-600 flex items-center">
                                            Stok
                                            @if ($sortBy === 'stock')
                                                <i
                                                    class="fas fa-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1 text-blue-600"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => 'created_at', 'direction' => $sortBy === 'created_at' && $sortDirection === 'asc' ? 'desc' : 'asc'])) }}"
                                            class="hover:text-blue-600 flex items-center">
                                            Dibuat Pada
                                            @if ($sortBy === 'created_at')
                                                <i
                                                    class="fas fa-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1 text-blue-600"></i>
                                            @endif
                                        </a>
                                    </th>
                                    @if (auth()->check() && auth()->user()->isAdmin())
                                        <th
                                            class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($products as $product)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            #{{ $product->id }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $product->product_name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ Str::limit($product->description, 50) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                            Rp {{ number_format($product->price, 2, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span
                                                class="px-3 py-1 rounded-full text-sm font-medium {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $product->stock }} unit
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            {{ $product->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        @if (auth()->check() && auth()->user()->isAdmin())
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm space-x-2">
                                                <a href="{{ route('products.edit', $product) }}"
                                                    class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition">
                                                    <i class="fas fa-edit mr-1"></i>Edit
                                                </a>
                                                <button
                                                    onclick="confirmDelete('{{ $product->id }}', '{{ addslashes($product->product_name) }}')"
                                                    class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition">
                                                    <i class="fas fa-trash mr-1"></i>Hapus
                                                </button>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 bg-white border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} dari
                                {{ $products->total() }} produk
                            </div>
                            <div class="flex items-center gap-2">
                                {{-- Previous Button --}}
                                <a href="{{ $products->previousPageUrl() }}"
                                    class="p-1.5 sm:p-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors {{ $products->onFirstPage() ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}"
                                    {{ $products->onFirstPage() ? 'disabled' : '' }}>
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </a>

                                {{-- Next Button --}}
                                <a href="{{ $products->nextPageUrl() }}"
                                    class="p-1.5 sm:p-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors {{ !$products->hasMorePages() ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}"
                                    {{ !$products->hasMorePages() ? 'disabled' : '' }}>
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <i class="fas fa-inbox text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-500 text-lg">
                            @if ($search)
                                Tidak ada produk yang cocok dengan pencarian "{{ $search }}"
                            @else
                                Belum ada produk.
                                @if (auth()->check() && auth()->user()->isAdmin())
                                    <a href="{{ route('products.create') }}"
                                        class="text-blue-600 hover:text-blue-700 font-medium">Tambah produk baru</a>
                                @endif
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md mx-4">
            <h3 class="text-lg font-bold text-gray-900 mb-2">
                <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>Hapus Produk
            </h3>
            <p class="text-gray-600 mb-2">Apakah Anda yakin ingin menghapus produk <strong id="productName"></strong>?
            </p>
            <p class="text-sm text-gray-500 mb-6">Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex gap-3 justify-end">
                <button onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function submitExportForm(event, exportUrl) {
            event.preventDefault();
            const dateInput = document.getElementById('exportDate');

            if (!dateInput.value) {
                alert('Silakan pilih tanggal terlebih dahulu');
                return false;
            }

            const url = exportUrl + '?date=' + dateInput.value + '&search={{ $search }}';
            window.location.href = url;
            return false;
        }

        function confirmDelete(productId, productName) {
            document.getElementById('productName').textContent = productName;
            document.getElementById('deleteForm').action = `/products/${productId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteModal();
            }
        });
    </script>
</body>

</html>
