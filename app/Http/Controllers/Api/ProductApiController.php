<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
            if ($request->filled('availability')) {
                if ($request->availability === 'in_stock') {
                    $query->where('stock_quantity', '>', 0);
                } elseif ($request->availability === 'out_of_stock') {
                    $query->where('stock_quantity', '=', 0);
                }
            }

        return response()->json($query->paginate(10));
    }
}
