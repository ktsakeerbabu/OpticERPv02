<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Branch;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\BranchProductStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['branch', 'supplier'])->latest('purchase_date')->paginate(25);
        return view('purchases.index', compact('purchases'));
    }

    public function getItems(Purchase $purchase)
    {
        $items = $purchase->items()->with('product')->get();
        $labels = \App\Models\BarcodeLabel::all();
        return response()->json([
            'items' => $items,
            'labels' => $labels
        ]);
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('purchases.create', compact('branches', 'suppliers', 'products'));
    }

    public function store(Request $request)
    {
        // Remove empty item rows submitted by the dynamic grid.
        $normalizedItems = collect($request->input('items', []))
            ->filter(fn ($item) => !empty($item['product_id']))
            ->values()
            ->all();
        $request->merge(['items' => $normalizedItems]);

        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'invoice_no' => ['nullable', 'string', 'max:100'],
            'po_no' => ['nullable', 'string', 'max:100'],
            'b_ref_no' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'charges' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:draft,confirmed'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.item_code' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.discount_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        return \DB::transaction(function () use ($validated, $request) {
            $lastId = Purchase::max('id') ?? 0;
            $docNo = 'DOC-' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);
            $purchaseNo = 'PUR-' . date('Ymd') . '-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

            $grossAmount = 0;
            $itemDiscountTotal = 0;
            $itemTaxTotal = 0;

            foreach ($validated['items'] as $itemData) {
                $qty = (int)$itemData['quantity'];
                $rate = (float)$itemData['rate'];
                $disc = (float)($itemData['discount_amount'] ?? 0);
                $tax = (float)($itemData['tax_amount'] ?? 0);
                
                $grossAmount += ($qty * $rate);
                $itemDiscountTotal += $disc;
                $itemTaxTotal += $tax;
            }

            $subtotal = $grossAmount - $itemDiscountTotal;
            $overallDiscount = (float)($validated['discount_amount'] ?? 0);
            $overallTax = (float)($validated['tax_amount'] ?? 0);
            $charges = (float)($validated['charges'] ?? 0);
            
            $netAmount = $subtotal - $overallDiscount + $overallTax + $charges;

            $status = $validated['status'] ?? 'confirmed';

            // Handle Attachment
            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('purchase_attachments', 'public');
            }

            $purchaseData = [
                'purchase_no' => $purchaseNo,
                'doc_no' => $docNo,
                'po_no' => $validated['po_no'] ?? null,
                'b_ref_no' => $validated['b_ref_no'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'due_date' => $validated['due_date'] ?? null,
                'branch_id' => $validated['branch_id'],
                'supplier_id' => $validated['supplier_id'],
                'status' => $status,
                'subtotal' => $subtotal,
                'discount_amount' => $overallDiscount,
                'tax_amount' => $overallTax,
                'charges' => $charges,
                'net_amount' => $netAmount,
                'remarks' => $validated['remarks'] ?? null,
                'created_by' => auth()->id(),
            ];

            // Backward/forward compatibility with different schema revisions.
            if (Schema::hasColumn('purchases', 'gross_amount')) {
                $purchaseData['gross_amount'] = $grossAmount;
            }
            if (Schema::hasColumn('purchases', 'grand_total')) {
                $purchaseData['grand_total'] = $netAmount;
            }

            $purchase = Purchase::create($purchaseData);

            // Update Supplier current balance if status is confirmed
            if ($status === 'confirmed') {
                $supplier = Supplier::find($purchase->supplier_id);
                if ($supplier) {
                    $supplier->increment('current_balance', $netAmount);
                }
            }

            // Save attachment info to remarks or separate table if exists
            if ($attachmentPath) {
                $purchase->remarks .= "\n[Attachment: " . $attachmentPath . "]";
                $purchase->save();
            }

            foreach ($validated['items'] as $itemData) {
                $qty = (int)$itemData['quantity'];
                $rate = (float)$itemData['rate'];
                $disc = (float)($itemData['discount_amount'] ?? 0);
                $tax = (float)($itemData['tax_amount'] ?? 0);
                $amount = ($qty * $rate) - $disc + $tax;

                $itemInsert = [
                    'purchase_id' => $purchase->id,
                    'product_id' => $itemData['product_id'],
                    'item_code' => $itemData['item_code'] ?? null,
                    'quantity' => $qty,
                    'rate' => $rate,
                    'discount_amount' => $disc,
                    'tax_amount' => $tax,
                ];

                // Backward/forward compatibility across purchase_items revisions.
                if (Schema::hasColumn('purchase_items', 'amount')) {
                    $itemInsert['amount'] = $amount;
                }
                if (Schema::hasColumn('purchase_items', 'line_total')) {
                    $itemInsert['line_total'] = $amount;
                }

                PurchaseItem::create($itemInsert);

                // Only increment stock if status is confirmed
                if ($status === 'confirmed') {
                    $stock = BranchProductStock::firstOrCreate(
                        ['branch_id' => $purchase->branch_id, 'product_id' => $itemData['product_id']],
                        ['quantity' => 0, 'reserved_quantity' => 0, 'reorder_level' => 0]
                    );
                    $stock->increment('quantity', $qty);
                }
            }

            if ($status === 'confirmed') {
                app(\App\Services\AccountingIntegrationService::class)->postPurchase($purchase->fresh());
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Purchase ' . ($status === 'draft' ? 'drafted' : 'saved') . ' successfully.',
                    'purchase_no' => $purchaseNo,
                    'redirect' => route('purchases.index')
                ]);
            }

            return redirect()->route('purchases.index')->with('success', 'Purchase ' . $purchaseNo . ' created successfully.');
        });
    }

    public function getLastRate(Request $request)
    {
        $productId = $request->product_id;
        $lastItem = PurchaseItem::where('product_id', $productId)
            ->latest('id')
            ->first();
        
        return response()->json([
            'last_rate' => $lastItem ? (float)$lastItem->rate : 0
        ]);
    }

    public function search(Request $request)
    {
        $q = $request->q;
        $purchases = Purchase::with('supplier')
            ->where('purchase_no', 'like', "%$q%")
            ->orWhere('invoice_no', 'like', "%$q%")
            ->orWhereHas('supplier', function($query) use ($q) {
                $query->where('name', 'like', "%$q%");
            })
            ->latest()
            ->limit(20)
            ->get();

        return response()->json([
            'purchases' => $purchases->map(fn($p)=>[
                'id' => $p->id,
                'purchase_no' => $p->purchase_no,
                'invoice_no' => $p->invoice_no,
                'purchase_date' => $p->purchase_date->format('Y-m-d'),
                'supplier_name' => $p->supplier->name,
                'net_amount' => (float)$p->net_amount,
                'status' => $p->status
            ])
        ]);
    }

    public function show(string $id)
    {
        $purchase = Purchase::with(['branch', 'supplier', 'items.product'])->findOrFail($id);
        return view('purchases.show', compact('purchase'));
    }

    public function edit(string $id)
    {
        $purchase = Purchase::with(['items.product'])->findOrFail($id);
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('purchases.edit', compact('purchase', 'branches', 'suppliers', 'products'));
    }

    public function update(Request $request, string $id)
    {
        $purchase = Purchase::findOrFail($id);
        if ($purchase->status === 'confirmed' && \App\Models\AccountingSourceJournal::where(['source_type' => 'purchase', 'source_id' => $purchase->id, 'event' => 'invoice'])->exists()) {
            return back()->with('error', 'This purchase has a posted accounting journal and cannot be edited. Create an adjustment or supplier debit note.');
        }

        $normalizedItems = collect($request->input('items', []))
            ->filter(fn ($item) => !empty($item['product_id']))
            ->values()
            ->all();
        $request->merge(['items' => $normalizedItems]);

        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'po_no' => ['nullable', 'string', 'max:100'],
            'b_ref_no' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'charges' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:draft,confirmed'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.item_code' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.discount_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        return \DB::transaction(function () use ($purchase, $validated) {
            $grossAmount = 0;
            $itemDiscountTotal = 0;
            foreach ($validated['items'] as $itemData) {
                $qty = (int)$itemData['quantity'];
                $rate = (float)$itemData['rate'];
                $disc = (float)($itemData['discount_amount'] ?? 0);
                $grossAmount += ($qty * $rate);
                $itemDiscountTotal += $disc;
            }
            $subtotal = $grossAmount - $itemDiscountTotal;
            $overallDiscount = (float)($validated['discount_amount'] ?? 0);
            $overallTax = (float)($validated['tax_amount'] ?? 0);
            $charges = (float)($validated['charges'] ?? 0);
            $netAmount = $subtotal - $overallDiscount + $overallTax + $charges;

            $purchaseData = [
                'po_no' => $validated['po_no'] ?? null,
                'b_ref_no' => $validated['b_ref_no'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'due_date' => $validated['due_date'] ?? null,
                'branch_id' => $validated['branch_id'],
                'supplier_id' => $validated['supplier_id'],
                'status' => $validated['status'] ?? 'confirmed',
                'subtotal' => $subtotal,
                'discount_amount' => $overallDiscount,
                'tax_amount' => $overallTax,
                'charges' => $charges,
                'net_amount' => $netAmount,
                'remarks' => $validated['remarks'] ?? null,
            ];
            if (Schema::hasColumn('purchases', 'gross_amount')) $purchaseData['gross_amount'] = $grossAmount;
            if (Schema::hasColumn('purchases', 'grand_total')) $purchaseData['grand_total'] = $netAmount;

            $purchase->update($purchaseData);
            $purchase->items()->delete();

            foreach ($validated['items'] as $itemData) {
                $qty = (int)$itemData['quantity'];
                $rate = (float)$itemData['rate'];
                $disc = (float)($itemData['discount_amount'] ?? 0);
                $tax = (float)($itemData['tax_amount'] ?? 0);
                $amount = ($qty * $rate) - $disc + $tax;

                $itemInsert = [
                    'purchase_id' => $purchase->id,
                    'product_id' => $itemData['product_id'],
                    'item_code' => $itemData['item_code'] ?? null,
                    'quantity' => $qty,
                    'rate' => $rate,
                    'discount_amount' => $disc,
                    'tax_amount' => $tax,
                ];
                if (Schema::hasColumn('purchase_items', 'amount')) $itemInsert['amount'] = $amount;
                if (Schema::hasColumn('purchase_items', 'line_total')) $itemInsert['line_total'] = $amount;
                PurchaseItem::create($itemInsert);
            }

            if ($purchase->status === 'confirmed') {
                app(\App\Services\AccountingIntegrationService::class)->postPurchase($purchase->fresh());
            }

            return redirect()->route('purchases.show', $purchase)->with('success', 'Purchase updated.');
        });
    }
    public function destroy(string $id) { return redirect()->route('purchases.index'); }
}
