<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class ProductsExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $search;
    protected $date;

    public function __construct($search = '', $date = '')
    {
        $this->search = $search;
        $this->date = $date;
    }

    public function collection()
    {
        $query = Product::query();

        if ($this->search) {
            $query->where('product_name', 'like', '%' . $this->search . '%');
        }

        if ($this->date) {
            $query->whereDate('created_at', $this->date);
        }

        return $query->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function ($product) {
                        return [
                            $product->id,
                            $product->product_name,
                            $product->description,
                            number_format($product->price, 2, ',', '.'),
                            $product->stock,
                            $product->created_at->format('d/m/Y H:i'),
                            $product->updated_at->format('d/m/Y H:i'),
                        ];
                    });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Produk',
            'Deskripsi',
            'Harga',
            'Stok',
            'Dibuat Pada',
            'Diperbarui Pada',
        ];
    }

    public function styles($sheet)
    {
        return [
            // Header styling
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '3B82F6'],
                ],
            ],
        ];
    }
}
