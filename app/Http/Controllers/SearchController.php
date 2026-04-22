<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function global(Request $request)
    {
        $q = $request->get('q');
        if (strlen($q) < 2) return response()->json([]);

        $customers = Customer::where('name', 'like', "%$q%")
            ->orWhere('phone', 'like', "%$q%")
            ->orWhere('code', 'like', "%$q%")
            ->take(5)->get(['id', 'name', 'code', 'phone']);

        $products = Product::where('name', 'like', "%$q%")
            ->orWhere('sku', 'like', "%$q%")
            ->orWhere('barcode', 'like', "%$q%")
            ->take(5)->get(['id', 'name', 'sku', 'price']);

        $sales = Sale::where('invoice_no', 'like', "%$q%")
            ->take(5)->get(['id', 'invoice_no', 'grand_total', 'invoice_date']);

        return response()->json([
            'customers' => $customers,
            'products'  => $products,
            'sales'     => $sales,
        ]);
    }
}
