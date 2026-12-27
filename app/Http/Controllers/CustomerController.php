<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Prescription;
use App\Models\Sale;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::query()->latest()->paginate(25);
        $accounting = app(\App\Services\PartyAccountingService::class);
        $customers->getCollection()->each(fn ($customer) => $accounting->syncCustomer($customer));
        return view('customers.index', compact('customers'));
    }

    public function create() { return view('customers.create'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => ['required','string','max:255'],
            'phone'         => ['nullable','string','max:50'],
            'email'         => ['nullable','email','max:255'],
            'gender'        => ['nullable','string','max:10'],
            'dob'           => ['nullable','date'],
            'address_line1' => ['nullable','string','max:255'],
        ]);

        $lastId   = Customer::max('id') ?? 0;
        $code     = 'CUST-'.str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);
        $customer = Customer::create(array_merge($validated, ['code' => $code]));

        if ($request->expectsJson()) {
            return response()->json(['success'=>true,'customer'=>$customer]);
        }
        return redirect()->route('customers.index')->with('status','Customer created successfully.');
    }

    public function show(string $id) { return redirect()->route('customers.index'); }
    public function edit(string $id) { return redirect()->route('customers.index'); }
    public function update(Request $request, string $id) { return redirect()->route('customers.index'); }
    public function destroy(string $id) { return redirect()->route('customers.index'); }
    public function purchaseHistory() { return view('customers.purchase-history'); }
    public function balance() { return view('customers.balance'); }
    public function reminders() { return view('customers.reminders'); }

    public function search(Request $request)
    {
        $q = $request->query('q', '');
        $customers = Customer::query()
            ->where('name', 'like', "%$q%")
            ->orWhere('phone', 'like', "%$q%")
            ->orWhere('email', 'like', "%$q%")
            ->orWhere('code', 'like', "%$q%")
            ->take(50)->get();

        return response()->json(['success' => true, 'customers' => $customers]);
    }

    public function lookupByPhone(Request $request)
    {
        $phone = $request->query('phone');
        if (!$phone) return response()->json(['found'=>false]);

        $customer = Customer::where('phone', $phone)->first();
        if (!$customer) return response()->json(['found'=>false]);

        $sales = Sale::with('branch')
            ->where('customer_id', $customer->id)
            ->latest('invoice_date')->take(5)
            ->get(['id','invoice_no','invoice_date','grand_total','status','branch_id','job_status','balance_amount']);

        // Full prescription details for auto-fill
        $prescriptions = Prescription::where('customer_id', $customer->id)
            ->latest('prescribed_at')->take(10)
            ->get(['id','prescribed_at','doctor_name','lens_recommendation','pd',
                   'od_sphere','od_cylinder','od_axis','od_add',
                   'os_sphere','os_cylinder','os_axis','os_add','remarks']);

        return response()->json([
            'found'         => true,
            'customer'      => $customer,
            'sales'         => $sales,
            'prescriptions' => $prescriptions,
        ]);
    }

    public function searchProducts(Request $request)
    {
        $q        = $request->query('q','');
        $branchId = $request->query('branch_id');

        $products = \App\Models\Product::with(['category','brand','stocks' => fn($q) => $q->when($branchId, fn($q) => $q->where('branch_id',$branchId))])
            ->where('is_active', true)
            ->where(function($query) use ($q) {
                $query->where('name','like',"%$q%")
                      ->orWhere('sku','like',"%$q%")
                      ->orWhere('barcode','like',"%$q%");
            })
            ->take(30)->get()
            ->map(function($p) use ($branchId) {
                $stock = $branchId ? $p->stocks->first() : null;
                return [
                    'id'            => $p->id,
                    'name'          => $p->name,
                    'sku'           => $p->sku,
                    'barcode'       => $p->barcode,
                    'type'          => $p->type,
                    'category'      => $p->category?->name,
                    'brand'         => $p->brand?->name,
                    'selling_price' => (float)$p->selling_price,
                    'purchase_price'=> (float)$p->purchase_price,
                    'stock'         => $stock ? (int)$stock->quantity : null,
                    'reserved'      => $stock ? (int)$stock->reserved_quantity : null,
                ];
            });

        return response()->json(['products'=>$products]);
    }
}
