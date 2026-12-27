<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchProductStock;
use App\Models\Product;
use App\Models\BarcodeSetting;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransferController extends Controller
{
    /**
     * Default branch for transfer OUT / IN (session, then user.branch_id, then first multi-location).
     */
    private function effectiveBranchId(): ?int
    {
        $user = auth()->user();
        if (!$user) return null;

        // Try session first, but verify access
        if (session()->has('branch_id')) {
            $sid = (int) session('branch_id');
            if ($user->canAccessBranch($sid)) {
                return $sid;
            }
        }

        // Try user's default branch
        if ($user->branch_id && $user->canAccessBranch((int) $user->branch_id)) {
            return (int) $user->branch_id;
        }

        // For multi-location users, try their assigned locations
        if (($user->location_type ?? '') === 'multi') {
            $first = $user->locations()->where('is_active', true)->orderBy('name')->first();
            return $first ? (int) $first->id : null;
        }

        return null;
    }

    public function index()
    {
        $user = auth()->user();
        $query = StockTransfer::with(['fromLocation', 'toLocation', 'creator']);

        // Filter history by branches the user can access
        if (($user->location_type ?? '') === 'all') {
            // No extra filter needed
        } elseif (($user->location_type ?? '') === 'multi') {
            $branchIds = $user->locations()->pluck('branches.id')->toArray();
            $query->where(function($q) use ($branchIds) {
                $q->whereIn('from_location_id', $branchIds)
                  ->orWhereIn('to_location_id', $branchIds);
            });
        } else {
            $query->where(function($q) use ($user) {
                $q->where('from_location_id', $user->branch_id)
                  ->orWhere('to_location_id', $user->branch_id);
            });
        }

        $transfers = $query->latest()->paginate(25);
        return view('inventory.transfers.index', compact('transfers'));
    }

    public function createOut()
    {
        $user = auth()->user();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $fromBranchId = $this->effectiveBranchId();
        $fromBranch = $fromBranchId ? Branch::find($fromBranchId) : null;

        return view('inventory.transfers.create_out', compact('branches', 'fromBranchId', 'fromBranch'));
    }

    public function createIn(Request $request)
    {
        $user = auth()->user();
        $pickableBranches = collect();
        $branchIds = [];

        if (($user->role === 'admin') || ($user->location_type ?? '') === 'all') {
            $pickableBranches = Branch::where('is_active', true)->orderBy('name')->get();
            $branchIds = $pickableBranches->pluck('id')->toArray();
        } elseif (($user->location_type ?? '') === 'multi') {
            $pickableBranches = $user->locations()->where('is_active', true)->orderBy('name')->get();
            $branchIds = $pickableBranches->pluck('id')->toArray();
        } else {
            $bid = (int) ($user->branch_id ?: $this->effectiveBranchId());
            if ($bid) {
                $pickableBranches = Branch::where('id', $bid)->get();
                $branchIds = [$bid];
            }
        }

        $receiveBranchId = $request->query('receive_branch_id');
        if ($receiveBranchId === 'all') {
            $receiveBranchId = null;
        } elseif ($receiveBranchId) {
            $receiveBranchId = (int) $receiveBranchId;
            if (!$user->canAccessBranch($receiveBranchId)) {
                abort(403, 'You cannot receive stock for this location.');
            }
        } else {
            // For admins/all-location users, default to "all" so they see every pending transfer
            if (($user->role === 'admin') || ($user->location_type ?? '') === 'all') {
                $receiveBranchId = null;
            } else {
                // Default to current effective branch for regular users
                $receiveBranchId = $this->effectiveBranchId();
            }
        }

        $pendingTransfers = StockTransfer::query()
            ->whereIn('status', ['sent', 'pending'])
            ->with(['fromLocation', 'toLocation', 'items.product'])
            ->latest('id');

        if ($receiveBranchId) {
            $pendingTransfers->where('to_location_id', $receiveBranchId);
        } else {
            // "All" view - filter by what the user is allowed to see
            if (!empty($branchIds)) {
                $pendingTransfers->whereIn('to_location_id', $branchIds);
            }
        }

        $pendingTransfers = $pendingTransfers->get();

        return view('inventory.transfers.create_in', compact(
            'pendingTransfers',
            'pickableBranches',
            'receiveBranchId'
        ));
    }

    public function getItems(StockTransfer $transfer)
    {
        if (! auth()->user()->canAccessBranch($transfer->to_location_id)) {
            abort(403);
        }

        return response()->json($transfer->items()->with('product')->get());
    }

    public function storeOut(Request $request)
    {
        $fromBranchId = $this->effectiveBranchId();
        if (! $fromBranchId) {
            return back()->withErrors(['from_location_id' => 'No default location is set for your login. Ask admin to assign a branch or pick receiving location first.'])->withInput();
        }
        $request->merge(['from_location_id' => $fromBranchId]);

        $validated = $request->validate([
            'date' => 'required|date',
            'from_location_id' => 'required|exists:branches,id',
            'to_location_id' => 'required|exists:branches,id|different:from_location_id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $requested = [];
        foreach ($validated['items'] as $item) {
            $productId = (int) $item['product_id'];
            $requested[$productId] = ($requested[$productId] ?? 0) + (int) $item['quantity'];
        }
        $productsById = Product::whereIn('id', array_keys($requested))->get()->keyBy('id');
        $stocksByProduct = BranchProductStock::where('branch_id', $validated['from_location_id'])
            ->whereIn('product_id', array_keys($requested))
            ->get()
            ->keyBy('product_id');
        $stockErrors = [];
        foreach ($requested as $productId => $requiredQty) {
            $availableQty = (int) ($stocksByProduct->get($productId)?->quantity ?? 0);
            if ($availableQty < $requiredQty) {
                $name = $productsById->get($productId)?->name ?? ('Product #' . $productId);
                $stockErrors[] = $name . ' — available: ' . $availableQty . ', requested: ' . $requiredQty;
            }
        }
        if ($stockErrors) {
            throw ValidationException::withMessages([
                'items' => 'Stock not available for transfer: ' . implode('; ', $stockErrors) . '.',
            ]);
        }

        return DB::transaction(function () use ($validated, $requested, $productsById) {
            // Lock and recheck stock to protect against two simultaneous transfers.
            $lockedStocks = BranchProductStock::where('branch_id', $validated['from_location_id'])
                ->whereIn('product_id', array_keys($requested))
                ->lockForUpdate()
                ->get()
                ->keyBy('product_id');
            foreach ($requested as $productId => $requiredQty) {
                $availableQty = (int) ($lockedStocks->get($productId)?->quantity ?? 0);
                if ($availableQty < $requiredQty) {
                    $name = $productsById->get($productId)?->name ?? ('Product #' . $productId);
                    throw ValidationException::withMessages([
                        'items' => 'Stock not available for transfer: ' . $name . ' — available: ' . $availableQty . ', requested: ' . $requiredQty . '.',
                    ]);
                }
            }

            $transfer = StockTransfer::create([
                'transfer_no' => 'TR-' . strtoupper(uniqid()),
                'date' => $validated['date'],
                'from_location_id' => $validated['from_location_id'],
                'to_location_id' => $validated['to_location_id'],
                'status' => 'sent',
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['items'] as $item) {
                StockTransferItem::create([
                    'stock_transfer_id' => $transfer->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                ]);

                // Reduce stock from source location
                $stock = BranchProductStock::where('product_id', $item['product_id'])
                    ->where('branch_id', $validated['from_location_id'])
                    ->first();

                $stock->decrement('quantity', $item['quantity']);
            }

            return redirect()->route('inventory.transfers.index')->with('success', 'Stock transfer initiated successfully.');
        });
    }

    public function barcodePrintOut(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'barcode_setting_id' => ['nullable', 'exists:barcode_settings,id'],
        ]);

        $setting = null;
        if (!empty($validated['barcode_setting_id'])) {
            $setting = BarcodeSetting::with('fields')->find($validated['barcode_setting_id']);
        }
        if (!$setting) {
            $setting = BarcodeSetting::with('fields')->latest('id')->first();
        }

        if (!$setting) {
            return back()->with('error', 'No barcode settings found. Please configure Barcode Setup first.');
        }

        $productIds = collect($validated['items'])->pluck('product_id')->unique()->values();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $labels = [];
        foreach ($validated['items'] as $row) {
            $p = $products->get($row['product_id']);
            if (!$p) continue;
            $labels[] = [
                'product_id' => $p->id,
                'name' => $p->name,
                'sku' => $p->sku,
                'barcode' => $p->barcode ?: $p->sku,
                'price' => (float) ($p->selling_price ?? 0),
                'copies' => (int) $row['quantity'],
            ];
        }

        return view('inventory.transfers.barcode-print', [
            'setting' => $setting,
            'labels' => $labels,
        ]);
    }

    public function receive(StockTransfer $transfer)
    {
        if (! auth()->user()->canAccessBranch($transfer->to_location_id)) {
            abort(403, 'You do not have permission to receive stock for the destination branch.');
        }

        if ($transfer->status === 'received') {
            return back()->with('error', 'Transfer already received.');
        }

        if (!in_array($transfer->status, ['sent', 'pending'])) {
            return back()->with('error', 'This transfer cannot be received in its current status (' . $transfer->status . ').');
        }

        return DB::transaction(function () use ($transfer) {
            foreach ($transfer->items as $item) {
                // Increase stock in destination location
                $stock = BranchProductStock::firstOrNew(
                    [
                        'product_id' => $item->product_id,
                        'branch_id' => $transfer->to_location_id
                    ]
                );

                // Initialize fields if new
                if (!$stock->exists) {
                    $stock->quantity = 0;
                    $stock->reserved_quantity = 0;
                    $stock->reorder_level = 0;
                }

                $stock->quantity = (int) ($stock->quantity ?? 0) + (int) $item->quantity;
                $stock->save();
            }

            $transfer->update(['status' => 'received']);

            return redirect()->route('inventory.transfers.create_in', ['receive_branch_id' => $transfer->to_location_id])
                ->with('success', 'Stock received and added to branch inventory.');
        });
    }

    public function show(StockTransfer $transfer)
    {
        $transfer->load(['fromLocation', 'toLocation', 'creator', 'items.product']);
        return view('inventory.transfers.show', compact('transfer'));
    }

    public function print(StockTransfer $transfer)
    {
        $transfer->load(['fromLocation', 'toLocation', 'creator', 'items.product']);
        return view('inventory.transfers.print', compact('transfer'));
    }
}
