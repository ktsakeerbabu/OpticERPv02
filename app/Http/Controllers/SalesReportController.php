<?php
namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('from')) {
            $query->whereDate('invoice_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('invoice_date', '<=', $request->to);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('payment_type')) {
            $query->where('payment_type', $request->payment_type);
        }
        if ($request->filled('prescribed_by')) {
            $query->where('prescribed_by', $request->prescribed_by);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('insurance_provider')) {
            $query->where('insurance_provider', 'like', '%' . $request->insurance_provider . '%');
        }

        return $query;
    }

    public function register(Request $request)
    {
        $query = Sale::with(['customer', 'branch', 'employee'])->where('status', 'confirmed');
        $this->applyFilters($query, $request);
        
        $sales = $query->latest('invoice_date')->paginate(50)->withQueryString();
        $branches = Branch::all();
        $doctors = Sale::select('prescribed_by')->distinct()->whereNotNull('prescribed_by')->pluck('prescribed_by');

        return view('reports.sales.register', compact('sales', 'branches', 'doctors'));
    }

    public function dailyDetails(Request $request)
    {
        $from = $request->input('from', today()->toDateString());
        $to = $request->input('to', $from);
        $branchId = $request->input('branch_id');
        $counter = trim((string) $request->input('counter', ''));

        $query = Sale::with(['customer', 'branch', 'employee', 'items.product'])
            ->where('status', 'confirmed')
            ->whereBetween('invoice_date', [$from, $to])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($counter !== '', fn ($q) => $q->where('counter', $counter))
            ->orderBy('invoice_date')
            ->orderBy('id');

        $sales = $query->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $counters = Sale::where('status', 'confirmed')
            ->whereBetween('invoice_date', [$from, $to])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereNotNull('counter')->where('counter', '<>', '')
            ->distinct()->orderBy('counter')->pluck('counter');

        $itemSummary = $sales->flatMap->items->groupBy('product_id')->map(function ($items) {
            $product = $items->first()->product;
            return [
                'id' => $product?->id,
                'name' => $product?->name ?? 'Unknown Item',
                'qty' => (float) $items->sum('quantity'),
                'amount' => (float) $items->sum('unit_price'),
                'discount' => (float) $items->sum('discount_amount'),
                'total' => (float) $items->sum('line_total'),
            ];
        })->sortBy('name')->values();

        $salespeople = $sales->groupBy(fn ($sale) => $sale->employee?->name ?? 'Unassigned')
            ->map(fn ($items, $name) => ['name' => $name, 'sales' => (float) $items->sum('grand_total')])
            ->sortByDesc('sales')->values();

        $payments = [
            'Cash' => (float) $sales->sum('by_cash'),
            'VISA / Card' => (float) $sales->sum('by_card'),
            'Bank' => (float) $sales->sum('by_bank'),
            'Insurance' => (float) $sales->sum('by_insurance'),
            'Gift Card' => (float) $sales->sum('by_gift'),
            'Credit / Pay Later' => (float) $sales->sum('balance_amount'),
        ];

        $totals = [
            'transactions' => $sales->count(),
            'qty' => (float) $sales->sum('total_quantity'),
            'sales' => (float) $sales->sum('gross_amount'),
            'discount' => (float) $sales->sum(fn ($sale) => (float) $sale->discount_amount + (float) $sale->item_discount_amount),
            'total' => (float) $sales->sum('grand_total'),
            'paid' => (float) $sales->sum('amount_paid'),
            'balance' => (float) $sales->sum('balance_amount'),
        ];

        return view('reports.sales.daily-details', compact(
            'sales', 'branches', 'counters', 'from', 'to', 'branchId', 'counter',
            'itemSummary', 'salespeople', 'payments', 'totals'
        ));
    }

    public function summary(Request $request)
    {
        $query = Sale::where('status', 'confirmed');
        $this->applyFilters($query, $request);

        $summary = $query->select(
            DB::raw('DATE(invoice_date) as date'),
            DB::raw('COUNT(id) as total_invoices'),
            DB::raw('SUM(grand_total) as total_amount'),
            DB::raw('SUM(amount_paid) as total_paid'),
            DB::raw('SUM(balance_amount) as total_balance')
        )->groupBy('date')->orderBy('date', 'desc')->get();

        $branches = Branch::all();
        return view('reports.sales.summary', compact('summary', 'branches'));
    }

    public function items(Request $request)
    {
        $query = SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.status', 'confirmed');

        if ($request->filled('from')) $query->whereDate('sales.invoice_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('sales.invoice_date', '<=', $request->to);
        if ($request->filled('branch_id')) $query->where('sales.branch_id', $request->branch_id);
        if ($request->filled('type')) $query->where('products.type', $request->type);
        if ($request->filled('prescribed_by')) $query->where('sales.prescribed_by', $request->prescribed_by);

        $items = $query->select(
            'products.name', 'products.sku', 'products.type',
            DB::raw('SUM(sale_items.quantity) as total_qty'),
            DB::raw('SUM(sale_items.line_total) as total_amount')
        )->groupBy('products.id', 'products.name', 'products.sku', 'products.type')
        ->orderBy('total_amount', 'desc')->get();

        $branches = Branch::all();
        $doctors = Sale::select('prescribed_by')->distinct()->whereNotNull('prescribed_by')->pluck('prescribed_by');
        $types = ['frame', 'lens', 'contact_lens', 'reading_glasses', 'accessory'];

        return view('reports.sales.items', compact('items', 'branches', 'doctors', 'types'));
    }

    public function collections(Request $request)
    {
        $query = Sale::where('status', 'confirmed');
        $this->applyFilters($query, $request);

        $collections = $query->select(
            DB::raw('SUM(by_cash) as cash'),
            DB::raw('SUM(by_card) as card'),
            DB::raw('SUM(by_bank) as bank'),
            DB::raw('SUM(by_insurance) as insurance'),
            DB::raw('SUM(by_gift) as gift'),
            DB::raw('SUM(amount_paid) as total')
        )->first();

        $branches = Branch::all();
        return view('reports.sales.collections', compact('collections', 'branches'));
    }

    public function outstanding(Request $request)
    {
        $query = Sale::with(['customer', 'branch'])
            ->where('status', 'confirmed')
            ->where('balance_amount', '>', 0);
        
        $this->applyFilters($query, $request);

        $sales = $query->latest('invoice_date')->paginate(50)->withQueryString();
        $branches = Branch::all();

        return view('reports.sales.outstanding', compact('sales', 'branches'));
    }

    public function itemCollections(Request $request)
    {
        // Break down collections by item type
        // This is complex because one sale can have multiple item types and multiple payment types
        // We'll estimate based on item total proportions
        $query = SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.status', 'confirmed');

        if ($request->filled('from')) $query->whereDate('sales.invoice_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('sales.invoice_date', '<=', $request->to);
        if ($request->filled('branch_id')) $query->where('sales.branch_id', $request->branch_id);

        $data = $query->select(
            'products.type',
            DB::raw('SUM(sale_items.line_total) as amount')
        )->groupBy('products.type')->get();

        $branches = Branch::all();
        return view('reports.sales.item-collections', compact('data', 'branches'));
    }

    public function bySalesman(Request $request)
    {
        $query = Sale::query()
            ->join('employees', 'sales.employee_id', '=', 'employees.id')
            ->where('sales.status', 'confirmed');

        $this->applyFilters($query, $request);

        $salesmanReport = $query->select(
            'employees.name',
            DB::raw('COUNT(sales.id) as total_invoices'),
            DB::raw('SUM(sales.grand_total) as total_amount'),
            DB::raw('SUM(sales.amount_paid) as total_received')
        )->groupBy('employees.id', 'employees.name')
        ->orderBy('total_amount', 'desc')->get();

        $branches = Branch::all();
        return view('reports.sales.by-salesman', compact('salesmanReport', 'branches'));
    }

    public function brands(Request $request)
    {
        $query = SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->where('sales.status', 'confirmed');

        if ($request->filled('from')) $query->whereDate('sales.invoice_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('sales.invoice_date', '<=', $request->to);
        if ($request->filled('branch_id')) $query->where('sales.branch_id', $request->branch_id);

        $brandReport = $query->select(
            'brands.name',
            DB::raw('COUNT(DISTINCT sales.id) as total_invoices'),
            DB::raw('SUM(sale_items.quantity) as total_qty'),
            DB::raw('SUM(sale_items.line_total) as total_amount')
        )->groupBy('brands.id', 'brands.name')
        ->orderBy('total_amount', 'desc')->get();

        $branches = Branch::all();
        return view('reports.sales.brands', compact('brandReport', 'branches'));
    }

    public function categories(Request $request)
    {
        $from = $request->input('from', today()->toDateString());
        $to = $request->input('to', $from);

        $salesQuery = Sale::query()->where('status', 'confirmed')
            ->whereDate('invoice_date', '>=', $from)
            ->whereDate('invoice_date', '<=', $to);
        $this->applyFilters($salesQuery, $request);
        $saleIds = $salesQuery->pluck('id');

        $items = SaleItem::with(['product.category'])
            ->whereIn('sale_id', $saleIds)
            ->get();

        $categoryReport = $items->groupBy(fn ($item) => $item->product?->category?->name ?? 'Other')
            ->map(function ($categoryItems, $name) {
                $qty = (float) $categoryItems->sum('quantity');
                $gross = (float) $categoryItems->sum(fn ($item) => (float) $item->quantity * (float) $item->unit_price);
                $discount = (float) $categoryItems->sum('discount_amount');
                $total = (float) $categoryItems->sum('line_total');
                $cost = (float) $categoryItems->sum(fn ($item) => (float) $item->quantity * (float) ($item->product?->purchase_price ?? 0));
                $profit = $total - $cost;

                return (object) [
                    'period' => '',
                    'name' => $name,
                    'total_qty' => $qty,
                    'gross_amount' => $gross,
                    'discount' => $discount,
                    'total_amount' => $total,
                    'cost' => $cost,
                    'profit' => $profit,
                    'profit_percent' => $total > 0 ? ($profit / $total) * 100 : 0,
                    'average_profit' => $qty > 0 ? $profit / $qty : 0,
                    'average_sale' => $qty > 0 ? $total / $qty : 0,
                ];
            })->sortByDesc('total_amount')->values();

        $periodLabel = $from === $to ? \Carbon\Carbon::parse($from)->format('Y-m') : $from . ' - ' . $to;
        $branches = Branch::all();
        return view('reports.sales.categories', compact('categoryReport', 'branches', 'from', 'to', 'periodLabel'));
    }
}
