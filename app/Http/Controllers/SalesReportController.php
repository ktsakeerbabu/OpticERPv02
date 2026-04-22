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
        $query = SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->where('sales.status', 'confirmed');

        if ($request->filled('from')) $query->whereDate('sales.invoice_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('sales.invoice_date', '<=', $request->to);
        if ($request->filled('branch_id')) $query->where('sales.branch_id', $request->branch_id);

        $categoryReport = $query->select(
            'product_categories.name',
            DB::raw('COUNT(DISTINCT sales.id) as total_invoices'),
            DB::raw('SUM(sale_items.quantity) as total_qty'),
            DB::raw('SUM(sale_items.line_total) as total_amount')
        )->groupBy('product_categories.id', 'product_categories.name')
        ->orderBy('total_amount', 'desc')->get();

        $branches = Branch::all();
        return view('reports.sales.categories', compact('categoryReport', 'branches'));
    }
}
