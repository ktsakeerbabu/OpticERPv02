<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchProductStock;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function opening(): View
    {
        $branches = Branch::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory.opening', compact('branches', 'products'));
    }

    public function saveOpening(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'items' => ['required', 'array'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['items'] as $row) {
            BranchProductStock::updateOrCreate(
                [
                    'branch_id' => $validated['branch_id'],
                    'product_id' => $row['product_id'],
                ],
                [
                    'quantity' => $row['quantity'],
                ]
            );
        }

        return back()->with('success', 'Opening stock saved.');
    }

    public function importOpening(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $rows = array_map('str_getcsv', file($request->file('file')->getRealPath()));
        if (count($rows) < 2) {
            return back()->withErrors(['file' => 'CSV is empty.']);
        }

        // Expected columns: sku,qty
        $imported = 0;
        DB::transaction(function () use ($rows, $validated, &$imported) {
            foreach (array_slice($rows, 1) as $row) {
                $sku = trim((string)($row[0] ?? ''));
                $qty = (int)($row[1] ?? 0);
                if ($sku === '') {
                    continue;
                }
                $product = Product::where('sku', $sku)->first();
                if (!$product) {
                    continue;
                }

                BranchProductStock::updateOrCreate(
                    [
                        'branch_id' => $validated['branch_id'],
                        'product_id' => $product->id,
                    ],
                    [
                        'quantity' => $qty,
                    ]
                );
                $imported++;
            }
        });

        return back()->with('success', "Opening stock imported. Rows updated: {$imported}");
    }

    public function adjustments(): View
    {
        $branches = Branch::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory.adjustments', compact('branches', 'products'));
    }

    public function saveAdjustment(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer'],
        ]);

        $stock = BranchProductStock::firstOrCreate(
            [
                'branch_id' => $validated['branch_id'],
                'product_id' => $validated['product_id'],
            ],
            [
                'quantity' => 0,
                'reserved_quantity' => 0,
                'reorder_level' => 0,
            ]
        );

        $stock->quantity += $validated['quantity'];
        $stock->save();

        return back()->with('success', 'Stock adjusted.');
    }

    public function transfer(): View
    {
        $branches = Branch::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory.transfer', compact('branches', 'products'));
    }

    public function saveTransfer(Request $request)
    {
        $validated = $request->validate([
            'from_branch_id' => ['required', 'different:to_branch_id', 'exists:branches,id'],
            'to_branch_id' => ['required', 'exists:branches,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        // reduce from source
        $from = BranchProductStock::firstOrCreate(
            [
                'branch_id' => $validated['from_branch_id'],
                'product_id' => $validated['product_id'],
            ],
            [
                'quantity' => 0,
                'reserved_quantity' => 0,
                'reorder_level' => 0,
            ]
        );

        $from->decrement('quantity', $validated['quantity']);

        // add to destination
        $to = BranchProductStock::firstOrCreate(
            [
                'branch_id' => $validated['to_branch_id'],
                'product_id' => $validated['product_id'],
            ],
            [
                'quantity' => 0,
                'reserved_quantity' => 0,
                'reorder_level' => 0,
            ]
        );

        $to->increment('quantity', $validated['quantity']);

        return back()->with('success', 'Stock transferred.');
    }

    public function barcode(): View
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory.barcode', compact('products'));
    }
}

