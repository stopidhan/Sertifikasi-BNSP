<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Exports\ProductsExport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(Request $request): View
    {
        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $search = $request->get('search', '');
        $perPage = $request->get('per_page', 5);

        // Validate sort column to prevent SQL injection
        $allowedSorts = ['product_name', 'price', 'stock', 'created_at'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query = Product::query();

        // Apply search filter
        if ($search) {
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        // Apply sorting
        $products = $query->orderBy($sortBy, $sortDirection)
                          ->paginate($perPage)
                          ->appends(request()->query());

        return view('products.index', [
            'products' => $products,
            'search' => $search,
            'sortBy' => $sortBy,
            'sortDirection' => $sortDirection,
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        // Only admins can create products
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only admins can create products.');
        }

        return view('products.create');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        // Only admins can store products
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only admins can create products.');
        }

        $validated = $request->validated();

        Product::create($validated);

        return redirect()->route('products.index')
                        ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        // Only admins can edit products
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only admins can edit products.');
        }

        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        // Only admins can update products
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only admins can update products.');
        }

        $validated = $request->validated();

        $product->update($validated);

        return redirect()->route('products.index')
                        ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Only admins can delete products
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only admins can delete products.');
        }

        $product->delete();

        return redirect()->route('products.index')
                        ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Export products to Excel
     */
    public function exportExcel(Request $request)
    {
        // Only authenticated users can export
        if (!auth()->check()) {
            abort(403, 'Unauthorized. Please login first.');
        }

        $search = $request->get('search', '');
        $date = $request->get('date');

        // Validate date
        if (!$date) {
            return redirect()->route('products.index')
                            ->with('error', 'Silakan pilih tanggal terlebih dahulu.');
        }

        $query = Product::query();

        if ($search) {
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        // Filter by date (created_at)
        $query->whereDate('created_at', $date);

        $products = $query->orderBy('created_at', 'desc')->get();

        return Excel::download(
            new ProductsExport($search, $date),
            'products-' . $date . '.xlsx'
        );
    }

    /**
     * Export products to PDF
     */
    public function exportPdf(Request $request)
    {
        // Only authenticated users can export
        if (!auth()->check()) {
            abort(403, 'Unauthorized. Please login first.');
        }

        $search = $request->get('search', '');
        $date = $request->get('date');

        // Validate date
        if (!$date) {
            return redirect()->route('products.index')
                            ->with('error', 'Silakan pilih tanggal terlebih dahulu.');
        }

        $query = Product::query();

        if ($search) {
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        // Filter by date (created_at)
        $query->whereDate('created_at', $date);

        $products = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('products.pdf', [
            'products' => $products,
            'title' => 'Data Produk Elektronik - ' . \Carbon\Carbon::parse($date)->format('d/m/Y'),
            'generated_at' => now()->format('d/m/Y H:i:s'),
        ]);

        return $pdf->download('products-' . $date . '.pdf');
    }
}
