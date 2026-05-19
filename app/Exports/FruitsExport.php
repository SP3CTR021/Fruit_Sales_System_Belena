<?php

namespace App\Exports;

use App\Models\Fruit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Collection;

class FruitsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $fruits;

    public function __construct(Collection $fruits)
    {
        $this->fruits = $fruits;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->fruits;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Category',
            'Price / kg ($)',
            'Stock Quantity',
            'Status',
            'Description',
            'Added On'
        ];
    }

    public function map($fruit): array
    {
        return [
            $fruit->id,
            $fruit->name,
            $fruit->category,
            $fruit->price_per_kg,
            $fruit->stock_quantity,
            $fruit->availability ? 'Available' : 'Out of Stock',
            $fruit->description,
            $fruit->created_at ? $fruit->created_at->format('Y-m-d') : '',
        ];
    }
}
