<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InventorySearchController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->get('q');
        $branchId = $request->get('branch_id');

        $products = Product::query()
            ->with(['stocks' => function($query) use ($branchId) {
                if ($branchId) {
                    $query->where('branch_id', $branchId);
                }
            }])
            ->where(function($query) use ($q) {
                $query->where('name', 'like', "%$q%")
                      ->orWhere('sku', 'like', "%$q%")
                      ->orWhere('barcode', 'like', "%$q%");
            })
            ->where('is_active', true)
            ->take(10)
            ->get()
            ->map(function($p) use ($branchId) {
                $stock = $branchId ? $p->getStockInBranch($branchId) : 0;
                return [
                    'id' => $p->id,
                    'text' => "[{$p->sku}] {$p->name} (Stock: {$stock})",
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'stock' => $stock
                ];
            });

        return response()->json($products);
    }
}
