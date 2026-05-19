<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\FruitsExport;
use Maatwebsite\Excel\Facades\Excel;

class FruitReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Fruit::query();

        // Filters
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('availability')) {
            $availability = $request->availability === 'available' ? 1 : 0;
            $query->where('availability', $availability);
        }

        // Sorting / predefined reports
        if ($request->filled('report_type')) {
            switch ($request->report_type) {
                case 'price_list':
                    $query->orderBy('price_per_kg', 'asc');
                    break;
                case 'out_of_stock':
                    $query->where('availability', 0)->orWhere('stock_quantity', 0);
                    break;
                case 'available':
                    $query->where('availability', 1)->where('stock_quantity', '>', 0);
                    break;
            }
        }

        $fruits = $query->get();
        
        // Get categories for filter dropdown
        $categories = Fruit::select('category')->distinct()->pluck('category');

        // Handling Exports
        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                $pdf = Pdf::loadView('reports.fruits_pdf', compact('fruits'));
                return $pdf->download('fruits_report.pdf');
            } elseif ($request->export === 'excel') {
                return Excel::download(new FruitsExport($fruits), 'fruits_report.xlsx');
            }
        }

        return view('reports.index', compact('fruits', 'categories'));
    }
}
