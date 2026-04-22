<?php

namespace App\Http\Controllers;

use App\Exports\VendorBalanceExport;
use App\Models\Branch;
use App\Models\BranchProductStock;
use App\Models\Brand;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\PaymentVoucher;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function dailySales(): View
    {
        $date = request('date') ? \Carbon\Carbon::parse(request('date')) : today();
        $sales = Sale::with('customer')
            ->whereDate('invoice_date', $date)
            ->where('status', 'confirmed')
            ->orderBy('invoice_no')
            ->get();

        $returnsBySale = SaleReturn::query()
            ->selectRaw('sale_id, SUM(refund_amount) as amount')
            ->whereDate('return_date', $date)
            ->where('status', 'approved')
            ->groupBy('sale_id')
            ->pluck('amount', 'sale_id');

        $returnedQtyBySale = SaleReturnItem::query()
            ->join('sale_returns', 'sale_return_items.sale_return_id', '=', 'sale_returns.id')
            ->whereDate('sale_returns.return_date', $date)
            ->where('sale_returns.status', 'approved')
            ->selectRaw('sale_returns.sale_id, SUM(sale_return_items.quantity) as qty')
            ->groupBy('sale_returns.sale_id')
            ->pluck('qty', 'sale_id');

        $sales->transform(function ($s) use ($returnsBySale, $returnedQtyBySale) {
            $returnAmount = (float)($returnsBySale[$s->id] ?? 0);
            $returnedQty = (int)($returnedQtyBySale[$s->id] ?? 0);
            $s->returned_amount = $returnAmount;
            $s->returned_qty = $returnedQty;
            $s->net_total = (float)$s->grand_total - $returnAmount;
            $s->net_qty = (int)$s->total_quantity - $returnedQty;
            return $s;
        });

        $total = $sales->sum('net_total');
        $returnTotal = $sales->sum('returned_amount');

        return view('reports.daily-sales', compact('date', 'sales', 'total', 'returnTotal'));
    }

    public function monthlySales(): View
    {
        $month = request('month', now()->month);
        $year  = request('year',  now()->year);

        $sales = Sale::with('customer')
            ->whereYear('invoice_date', $year)
            ->whereMonth('invoice_date', $month)
            ->where('status', 'confirmed')
            ->orderBy('invoice_date')
            ->get();

        $total = $sales->sum('grand_total');

        return view('reports.monthly-sales', compact('month', 'year', 'sales', 'total'));
    }

    public function productSales(): View
    {
        $from = request('from', today()->toDateString());
        $to = request('to', today()->toDateString());

        $rows = Sale::query()
            ->selectRaw('products.id, products.name, products.sku, SUM(sale_items.quantity) as qty, SUM(sale_items.line_total) as amount')
            ->join('sale_items', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products',   'sale_items.product_id', '=', 'products.id')
            ->where('sales.status', 'confirmed')
            ->whereBetween('sales.invoice_date', [$from, $to])
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('amount')
            ->get();

        $returns = SaleReturnItem::query()
            ->join('sale_returns', 'sale_return_items.sale_return_id', '=', 'sale_returns.id')
            ->join('products', 'sale_return_items.product_id', '=', 'products.id')
            ->where('sale_returns.status', 'approved')
            ->whereBetween('sale_returns.return_date', [$from, $to])
            ->selectRaw('products.id, SUM(sale_return_items.quantity) as qty, SUM(sale_return_items.line_total) as amount')
            ->groupBy('products.id')
            ->get()
            ->keyBy('id');

        $rows = $rows->map(function ($r) use ($returns) {
            $ret = $returns->get($r->id);
            $retQty = (int)($ret->qty ?? 0);
            $retAmt = (float)($ret->amount ?? 0);
            $r->return_qty = $retQty;
            $r->return_amount = $retAmt;
            $r->net_qty = (int)$r->qty - $retQty;
            $r->net_amount = (float)$r->amount - $retAmt;
            return $r;
        });

        return view('reports.product-sales', ['rows' => $rows, 'from' => $from, 'to' => $to]);
    }

    public function customerPurchases(): View
    {
        $rows = Sale::query()
            ->selectRaw('customers.id, customers.name, customers.code, SUM(sales.grand_total) as amount, COUNT(sales.id) as invoices')
            ->join('customers', 'sales.customer_id', '=', 'customers.id')
            ->where('sales.status', 'confirmed')
            ->groupBy('customers.id', 'customers.name', 'customers.code')
            ->orderByDesc('amount')
            ->get();

        return view('reports.customer-purchases', ['rows' => $rows]);
    }

    public function stock(): View
    {
        $branchId = request('branch_id');
        $brandId = request('brand_id');
        $categoryId = request('category_id');

        $stocks = BranchProductStock::with(['branch', 'product.brand', 'product.category'])
            ->join('branches', 'branch_product_stocks.branch_id', '=', 'branches.id')
            ->join('products', 'branch_product_stocks.product_id', '=', 'products.id')
            ->when($branchId, fn ($q) => $q->where('branch_product_stocks.branch_id', $branchId))
            ->when($brandId, fn ($q) => $q->where('products.brand_id', $brandId))
            ->when($categoryId, fn ($q) => $q->where('products.product_category_id', $categoryId))
            ->orderBy('branches.name')
            ->orderBy('products.name')
            ->select('branch_product_stocks.*')
            ->get();

        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $categories = ProductCategory::orderBy('name')->get();

        $totalQty = $stocks->sum('quantity');
        $totalValue = $stocks->sum(fn ($r) => (int) $r->quantity * (float) ($r->product?->purchase_price ?? 0));

        return view('reports.stock', compact(
            'stocks',
            'branches',
            'brands',
            'categories',
            'branchId',
            'brandId',
            'categoryId',
            'totalQty',
            'totalValue'
        ));
    }

    public function profitLoss(): View
    {
        $from = request('from', now()->startOfMonth()->toDateString());
        $to = request('to', now()->toDateString());

        $grossSales = (float) Sale::whereBetween('invoice_date', [$from, $to])
            ->where('status', 'confirmed')
            ->sum('grand_total');
        
        $returns = (float) SaleReturn::whereBetween('return_date', [$from, $to])
            ->where('status', 'approved')
            ->sum('refund_amount');
        
        $netSales = $grossSales - $returns;

        // Estimate COGS based on sale items' product purchase prices
        $cogs = (float) \App\Models\SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.invoice_date', [$from, $to])
            ->where('sales.status', 'confirmed')
            ->selectRaw('SUM(sale_items.quantity * COALESCE(products.purchase_price, 0)) as total')
            ->value('total') ?? 0;

        $grossProfit = $netSales - $cogs;

        // Detailed expenses breakdown
        $expensesByAccount = Expense::with('account')
            ->whereBetween('expense_date', [$from, $to])
            ->selectRaw('account_id, SUM(amount) as total')
            ->groupBy('account_id')
            ->get();

        $totalExpenses = $expensesByAccount->sum('total');
        $netIncome = $grossProfit - $totalExpenses;

        return view('reports.profit-loss', compact(
            'from',
            'to',
            'grossSales',
            'returns',
            'netSales',
            'cogs',
            'grossProfit',
            'expensesByAccount',
            'totalExpenses',
            'netIncome'
        ));
    }

    public function balanceSheet(): View
    {
        $asOf = request('as_of', now()->toDateString());

        // Assets
        $inventoryValue = (float) (BranchProductStock::query()
            ->join('products', 'branch_product_stocks.product_id', '=', 'products.id')
            ->selectRaw('SUM(branch_product_stocks.quantity * COALESCE(products.purchase_price, 0)) as total')
            ->value('total') ?? 0);

        $accountsReceivable = (float) Sale::where('status', 'confirmed')
            ->whereDate('invoice_date', '<=', $asOf)
            ->sum('balance_amount');

        // Estimate Cash/Bank based on all recorded transactions up to $asOf
        $cashIn = (float) Sale::where('status', 'confirmed')
            ->whereDate('invoice_date', '<=', $asOf)
            ->sum('amount_paid');
        
        $cashOutPurchases = (float) Purchase::whereDate('purchase_date', '<=', $asOf)
            ->where('status', 'confirmed')
            ->sum('amount_paid');
        
        $cashOutExpenses = (float) Expense::whereDate('expense_date', '<=', $asOf)
            ->sum('amount');
        
        $estimatedCash = $cashIn - $cashOutPurchases - $cashOutExpenses;

        $totalAssets = $inventoryValue + max(0, $accountsReceivable) + $estimatedCash;

        // Liabilities
        $accountsPayable = max(0, (float) Supplier::query()->sum('current_balance'));
        $totalLiabilities = $accountsPayable;

        // Equity
        $equity = $totalAssets - $totalLiabilities;

        return view('reports.balance-sheet', compact(
            'asOf',
            'inventoryValue',
            'accountsReceivable',
            'estimatedCash',
            'totalAssets',
            'accountsPayable',
            'totalLiabilities',
            'equity'
        ));
    }

    public function lowStock(): View
    {
        $stocks = BranchProductStock::with(['branch', 'product'])
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->join('branches', 'branch_product_stocks.branch_id', '=', 'branches.id')
            ->join('products', 'branch_product_stocks.product_id', '=', 'products.id')
            ->orderBy('branches.name')
            ->orderBy('products.name')
            ->select('branch_product_stocks.*')
            ->get();

        return view('reports.low-stock', compact('stocks'));
    }

    public function purchases(): View
    {
        $from = request('from', now()->startOfMonth()->toDateString());
        $to   = request('to',   now()->toDateString());

        $purchases = Purchase::with(['supplier', 'branch'])
            ->whereBetween('purchase_date', [$from, $to])
            ->latest('purchase_date')
            ->get();

        $total = $purchases->sum(fn ($p) => (float)($p->grand_total ?? $p->net_amount ?? 0));

        return view('reports.purchases', compact('purchases', 'total', 'from', 'to'));
    }

    public function vendorBalance(): View
    {
        $from = request('from', now()->startOfMonth()->toDateString());
        $to = request('to', now()->toDateString());
        $supplierId = request('supplier_id');
        $whatsAppPhone = request('whatsapp_phone');

        $suppliers = Supplier::orderBy('name')->get();
        $vendors = $this->buildVendorBalanceRows($from, $to, $supplierId);

        $totals = [
            'opening' => $vendors->sum('opening_total'),
            'purchase' => $vendors->sum('purchase_total'),
            'paid' => $vendors->sum('paid_total'),
            'balance' => $vendors->sum('ledger_balance'),
        ];

        $waUrl = null;
        if (!empty($whatsAppPhone)) {
            $digits = preg_replace('/\D+/', '', (string)$whatsAppPhone);
            if (!empty($digits)) {
                $msg = "Vendor Balance Report%0A"
                    ."Period: {$from} to {$to}%0A"
                    ."Vendors: ".$vendors->count()."%0A"
                    ."Opening: ".number_format((float)$totals['opening'], 2)."%0A"
                    ."Purchases: ".number_format((float)$totals['purchase'], 2)."%0A"
                    ."Payments: ".number_format((float)$totals['paid'], 2)."%0A"
                    ."Balance: ".number_format((float)$totals['balance'], 2);
                $waUrl = "https://wa.me/{$digits}?text={$msg}";
            }
        }

        return view('reports.vendor-balance', compact(
            'suppliers',
            'vendors',
            'from',
            'to',
            'supplierId',
            'whatsAppPhone',
            'waUrl',
            'totals'
        ));
    }

    public function vendorBalanceExport(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());
        $supplierId = $request->input('supplier_id');
        $vendors = $this->buildVendorBalanceRows($from, $to, $supplierId);

        $filename = 'vendor_balance_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new VendorBalanceExport($vendors), $filename);
    }

    public function vendorLedger(): View
    {
        $supplierId = (int)request('supplier_id');
        $from = request('from', now()->startOfMonth()->toDateString());
        $to = request('to', now()->toDateString());
        
        $suppliers = Supplier::orderBy('name')->get();
        $supplier = $supplierId ? Supplier::find($supplierId) : null;

        $entries = collect();
        $openingBalance = 0;

        if ($supplier) {
            $openingBase = (float)($supplier->opening_balance ?? 0);
            
            $purchaseBefore = (float)Purchase::where('supplier_id', $supplier->id)
                ->whereIn('status', ['confirmed', 'posted'])
                ->where('purchase_date', '<', $from)
                ->sum(\DB::raw('COALESCE(grand_total, net_amount, 0)'));
            
            $paymentBefore = (float)PaymentVoucher::where('pay_to_supplier_id', $supplier->id)
                ->where('status', 'posted')
                ->where('voucher_date', '<', $from)
                ->sum(\DB::raw('COALESCE(net_amount, total_amount, 0)'));

            $openingBalance = $openingBase + $purchaseBefore - $paymentBefore;

            $purchases = Purchase::where('supplier_id', $supplier->id)
                ->whereIn('status', ['confirmed', 'posted'])
                ->whereBetween('purchase_date', [$from, $to])
                ->get()
                ->map(fn ($p) => [
                    'date' => is_string($p->purchase_date) ? $p->purchase_date : $p->purchase_date->format('Y-m-d'),
                    'type' => 'Purchase',
                    'doc' => $p->invoice_no ?: $p->purchase_no,
                    'debit' => (float)($p->grand_total ?: $p->net_amount ?: 0),
                    'credit' => 0.0,
                ]);

            $payments = PaymentVoucher::where('pay_to_supplier_id', $supplier->id)
                ->where('status', 'posted')
                ->whereBetween('voucher_date', [$from, $to])
                ->get()
                ->map(fn ($v) => [
                    'date' => is_string($v->voucher_date) ? $v->voucher_date : $v->voucher_date->format('Y-m-d'),
                    'type' => 'Payment',
                    'doc' => $v->doc_no,
                    'debit' => 0.0,
                    'credit' => (float)($v->net_amount ?: $v->total_amount ?: 0),
                ]);

            $entries = $purchases->concat($payments)->sortBy(function($item) {
                return $item['date'] . $item['doc'];
            })->values();
        }

        return view('reports.vendor-ledger', compact('suppliers', 'supplier', 'entries', 'openingBalance', 'from', 'to'));
    }

    public function profit(): View
    {
        $month = request('month', now()->month);
        $year  = request('year',  now()->year);

        $salesTotal = Sale::whereYear('invoice_date', $year)
            ->whereMonth('invoice_date', $month)
            ->where('status', 'confirmed')
            ->sum('grand_total');

        $purchaseTotal = Purchase::whereYear('purchase_date', $year)
            ->whereMonth('purchase_date', $month)
            ->sum('grand_total');

        $expenseTotal = \App\Models\Expense::whereYear('expense_date', $year)
            ->whereMonth('expense_date', $month)
            ->sum('amount');

        $profit = $salesTotal - $purchaseTotal - $expenseTotal;

        return view('reports.profit', compact('month', 'year', 'salesTotal', 'purchaseTotal', 'expenseTotal', 'profit'));
    }

    public function pendingOrders(): \Illuminate\View\View
    {
        $orders = \App\Models\Sale::with(['customer','branch','employee'])
            ->where('order_type','sales_order')
            ->whereNotIn('job_status',['delivered','cancelled'])
            ->where('status','confirmed')
            ->orderBy('invoice_date')
            ->paginate(25);
        return view('reports.pending-orders', compact('orders'));
    }

    public function salesReturns(): \Illuminate\View\View
    {
        $returns = \App\Models\SaleReturn::with(['sale','customer','branch','employee'])
            ->latest('return_date')->paginate(25);
        return view('reports.sales-returns', compact('returns'));
    }

    public function stockDetailed(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());
        
        // Multi-select filters
        $supplierIds = $request->input('supplier_ids', []);
        $branchId = $request->input('branch_id');
        $brandIds = $request->input('brand_ids', []);
        $categoryIds = $request->input('category_ids', []);

        $suppliers = Supplier::orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $categories = ProductCategory::orderBy('name')->get();

        $rows = $this->buildStockRows($from, $to, $supplierIds, $branchId, $brandIds, $categoryIds);

        return view('reports.stock-detailed', compact(
            'rows', 'suppliers', 'branches', 'brands', 'categories',
            'from', 'to', 'supplierIds', 'branchId', 'brandIds', 'categoryIds'
        ));
    }

    public function stockDetailedExport(Request $request): StreamedResponse
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());
        
        $supplierIds = $request->input('supplier_ids', []);
        $branchId = $request->input('branch_id');
        $brandIds = $request->input('brand_ids', []);
        $categoryIds = $request->input('category_ids', []);

        $rows = $this->buildStockRows($from, $to, $supplierIds, $branchId, $brandIds, $categoryIds);

        $filename = 'stock_report_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        return response()->stream(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Item#', 'Barcode', 'Item Name', 'Brand', 'Opening', 'Purchase', 'Transfer In', 'Transfer Out', 'Sales', 'Sales Return', 'Issued', 'Adjustment', 'On DO', 'On SO', 'Balance']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['id'],
                    $row['barcode'],
                    $row['product_name'],
                    $row['brand_name'],
                    $row['opening'],
                    $row['purchase'],
                    $row['transfer_in'],
                    $row['transfer_out'],
                    $row['sales'],
                    $row['sales_return'],
                    $row['issued'],
                    $row['adjustment'],
                    $row['on_do'],
                    $row['on_so'],
                    $row['balance'],
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }

    private function buildStockRows(string $from, string $to, array $supplierIds = [], $branchId = null, array $brandIds = [], array $categoryIds = []): array
    {
        $products = Product::with(['brand', 'category', 'supplier'])
            ->when(!empty($supplierIds), fn ($q) => $q->whereIn('supplier_id', $supplierIds))
            ->when(!empty($brandIds), fn ($q) => $q->whereIn('brand_id', $brandIds))
            ->when(!empty($categoryIds), fn ($q) => $q->whereIn('product_category_id', $categoryIds))
            ->orderBy('name')
            ->get();

        $rows = [];
        foreach ($products as $product) {
            // CURRENT STOCK (snapshot)
            $currentStock = (int)BranchProductStock::where('product_id', $product->id)
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->sum('quantity');

            // --- CALCULATE MOVEMENTS BETWEEN FROM AND TO ---

            $purchaseWithin = (int)\App\Models\PurchaseItem::query()
                ->join('purchases', 'purchase_items.purchase_id', '=', 'purchases.id')
                ->where('purchase_items.product_id', $product->id)
                ->when($branchId, fn ($q) => $q->where('purchases.branch_id', $branchId))
                ->whereBetween('purchases.purchase_date', [$from, $to])
                ->where('purchases.status', 'confirmed')
                ->sum('purchase_items.quantity');

            $salesWithin = (int)\App\Models\SaleItem::query()
                ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->where('sale_items.product_id', $product->id)
                ->when($branchId, fn ($q) => $q->where('sales.branch_id', $branchId))
                ->whereBetween('sales.invoice_date', [$from, $to])
                ->where('sales.status', 'confirmed')
                ->sum('sale_items.quantity');

            $returnsWithin = (int)SaleReturnItem::query()
                ->join('sale_returns', 'sale_return_items.sale_return_id', '=', 'sale_returns.id')
                ->where('sale_return_items.product_id', $product->id)
                ->when($branchId, fn ($q) => $q->where('sale_returns.branch_id', $branchId))
                ->whereBetween('sale_returns.return_date', [$from, $to])
                ->where('sale_returns.status', 'approved')
                ->sum('sale_return_items.quantity');

            // Transfers (In/Out)
            $trfInWithin = (int)\App\Models\StockTransferItem::query()
                ->join('stock_transfers', 'stock_transfer_items.stock_transfer_id', '=', 'stock_transfers.id')
                ->where('stock_transfer_items.product_id', $product->id)
                ->where('stock_transfers.status', 'received')
                ->when($branchId, fn ($q) => $q->where('stock_transfers.to_location_id', $branchId))
                ->whereBetween('stock_transfers.date', [$from, $to])
                ->sum('stock_transfer_items.quantity');

            $trfOutWithin = (int)\App\Models\StockTransferItem::query()
                ->join('stock_transfers', 'stock_transfer_items.stock_transfer_id', '=', 'stock_transfers.id')
                ->where('stock_transfer_items.product_id', $product->id)
                ->whereIn('stock_transfers.status', ['sent', 'received'])
                ->when($branchId, fn ($q) => $q->where('stock_transfers.from_location_id', $branchId))
                ->whereBetween('stock_transfers.date', [$from, $to])
                ->sum('stock_transfer_items.quantity');

            // --- CALCULATE MOVEMENTS AFTER TO DATE --- (to backtrack from current stock)

            $purchaseAfterTo = (int)\App\Models\PurchaseItem::query()
                ->join('purchases', 'purchase_items.purchase_id', '=', 'purchases.id')
                ->where('purchase_items.product_id', $product->id)
                ->when($branchId, fn ($q) => $q->where('purchases.branch_id', $branchId))
                ->whereDate('purchases.purchase_date', '>', $to)
                ->where('purchases.status', 'confirmed')
                ->sum('purchase_items.quantity');

            $salesAfterTo = (int)\App\Models\SaleItem::query()
                ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->where('sale_items.product_id', $product->id)
                ->when($branchId, fn ($q) => $q->where('sales.branch_id', $branchId))
                ->whereDate('sales.invoice_date', '>', $to)
                ->where('sales.status', 'confirmed')
                ->sum('sale_items.quantity');

            $returnsAfterTo = (int)SaleReturnItem::query()
                ->join('sale_returns', 'sale_return_items.sale_return_id', '=', 'sale_returns.id')
                ->where('sale_return_items.product_id', $product->id)
                ->when($branchId, fn ($q) => $q->where('sale_returns.branch_id', $branchId))
                ->whereDate('sale_returns.return_date', '>', $to)
                ->where('sale_returns.status', 'approved')
                ->sum('sale_return_items.quantity');

            $trfInAfterTo = (int)\App\Models\StockTransferItem::query()
                ->join('stock_transfers', 'stock_transfer_items.stock_transfer_id', '=', 'stock_transfers.id')
                ->where('stock_transfer_items.product_id', $product->id)
                ->where('stock_transfers.status', 'received')
                ->when($branchId, fn ($q) => $q->where('stock_transfers.to_location_id', $branchId))
                ->whereDate('stock_transfers.date', '>', $to)
                ->sum('stock_transfer_items.quantity');

            $trfOutAfterTo = (int)\App\Models\StockTransferItem::query()
                ->join('stock_transfers', 'stock_transfer_items.stock_transfer_id', '=', 'stock_transfers.id')
                ->where('stock_transfer_items.product_id', $product->id)
                ->whereIn('stock_transfers.status', ['sent', 'received'])
                ->when($branchId, fn ($q) => $q->where('stock_transfers.from_location_id', $branchId))
                ->whereDate('stock_transfers.date', '>', $to)
                ->sum('stock_transfer_items.quantity');

            // Backtrack to "Balance as of TO"
            // balanceAsOfTo = Current - (Purchases after TO) + (Sales after TO) - (Returns after TO) + (TrfOut after TO) - (TrfIn after TO)
            $balanceAsOfTo = $currentStock - $purchaseAfterTo + $salesAfterTo - $returnsAfterTo + $trfOutAfterTo - $trfInAfterTo;

            // Opening = (Balance as of TO) - (Purchases within) + (Sales within) - (Returns within) + (TrfOut within) - (TrfIn within)
            $opening = $balanceAsOfTo - $purchaseWithin + $salesWithin - $returnsWithin + $trfOutWithin - $trfInWithin;

            // On SO (Pending Sales Orders - current reserved quantity)
            $onSO = (int)BranchProductStock::where('product_id', $product->id)
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->sum('reserved_quantity');

            // On DO (Orders ready for delivery)
            $onDO = (int)\App\Models\SaleItem::query()
                ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->where('sale_items.product_id', $product->id)
                ->where('sales.job_status', 'ready')
                ->when($branchId, fn ($q) => $q->where('sales.branch_id', $branchId))
                ->sum('sale_items.quantity');

            $rows[] = [
                'id' => $product->id,
                'barcode' => $product->barcode ?: $product->sku,
                'product_name' => $product->name,
                'sku' => $product->sku,
                'brand_name' => $product->brand?->name ?? '—',
                'opening' => $opening,
                'purchase' => $purchaseWithin,
                'transfer_in' => $trfInWithin,
                'transfer_out' => $trfOutWithin,
                'sales' => $salesWithin,
                'sales_return' => $returnsWithin,
                'issued' => 0, // Placeholder
                'adjustment' => 0, // Placeholder
                'on_do' => $onDO,
                'on_so' => $onSO,
                'balance' => $balanceAsOfTo,
            ];
        }

        return $rows;
    }

    private function buildVendorBalanceRows(string $from, string $to, $supplierId = null)
    {
        return Supplier::query()
            ->when($supplierId, fn ($q) => $q->where('id', $supplierId))
            ->orderBy('name')
            ->get()
            ->map(function ($v) use ($from, $to) {
                $openingBase = (float)($v->opening_balance ?? 0);
                
                $purchaseBefore = (float)Purchase::where('supplier_id', $v->id)
                    ->whereIn('status', ['confirmed', 'posted'])
                    ->where('purchase_date', '<', $from)
                    ->sum(\DB::raw('COALESCE(grand_total, net_amount, 0)'));
                
                $paymentBefore = (float)PaymentVoucher::where('pay_to_supplier_id', $v->id)
                    ->where('status', 'posted')
                    ->where('voucher_date', '<', $from)
                    ->sum(\DB::raw('COALESCE(net_amount, total_amount, 0)'));

                $periodPurchases = (float)Purchase::where('supplier_id', $v->id)
                    ->whereIn('status', ['confirmed', 'posted'])
                    ->whereBetween('purchase_date', [$from, $to])
                    ->sum(\DB::raw('COALESCE(grand_total, net_amount, 0)'));
                
                $periodPayments = (float)PaymentVoucher::where('pay_to_supplier_id', $v->id)
                    ->where('status', 'posted')
                    ->whereBetween('voucher_date', [$from, $to])
                    ->sum(\DB::raw('COALESCE(net_amount, total_amount, 0)'));

                $opening = $openingBase + $purchaseBefore - $paymentBefore;
                $closing = $opening + $periodPurchases - $periodPayments;

                $v->opening_total = $opening;
                $v->purchase_total = $periodPurchases;
                $v->paid_total = $periodPayments;
                $v->ledger_balance = $closing;
                return $v;
            });
    }
}