<?php
namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Models\BranchProductStock;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class SaleController extends Controller
{
    // ── Index / JSON pending orders ──────────────────────────────
    public function index(Request $request)
    {
        if ($request->expectsJson() || $request->query('pos_pending')) {
            $sales = Sale::with(['customer','branch'])
                ->where('status','confirmed')
                ->whereNotIn('job_status',['delivered','cancelled'])
                ->latest('invoice_date')->take(100)->get()
                ->map(fn($s) => [
                    'id'             => $s->id,
                    'invoice_no'     => $s->invoice_no,
                    'invoice_date'   => $s->invoice_date?->format('d M Y'),
                    'customer_id'    => $s->customer_id,
                    'customer_name'  => $s->customer?->name,
                    'customer_phone' => $s->customer?->phone,
                    'job_status'     => $s->job_status,
                    'payment_status' => $s->payment_status,
                    'grand_total'    => (float)$s->grand_total,
                    'amount_paid'    => (float)$s->amount_paid,
                    'balance_amount' => (float)$s->balance_amount,
                    'order_type'     => $s->order_type,
                ]);
            return response()->json(['sales'=>$sales]);
        }
        $sales = Sale::with(['branch','customer','employee'])->latest('invoice_date')->paginate(25);
        return view('sales.index', compact('sales'));
    }

    // ── Create Sales Order ───────────────────────────────────────
    public function createOrder(Request $request): View
    {
        $branches      = Branch::where('is_active', true)->orderBy('name')->get();
        $customers     = Customer::where('is_active', true)->orderBy('name')->get();
        $salesPersons  = Employee::salesPersons()->orderBy('name')->get();
        $technicians   = Employee::active()->orderBy('name')->get();
        $products      = Product::where('is_active', true)->with(['category','brand','stocks'])->orderBy('name')->get();
        
        $selectedCustomer = null;
        if ($request->has('customer')) {
            $selectedCustomer = Customer::with('prescriptions')->find($request->customer);
        }

        return view('sales.create-order', compact('branches','customers','salesPersons','technicians','products', 'selectedCustomer'));
    }

    // ── Store Sales Order ────────────────────────────────────────
    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'branch_id'        => ['required','exists:branches,id'],
            'customer_id'      => ['nullable','exists:customers,id'],
            'invoice_date'     => ['required','date'],
            'delivery_date'    => ['nullable','date'],
            'employee_id'      => ['required','exists:employees,id'],
            'technician_id'    => ['nullable','exists:employees,id'],
            'prescription_id'  => ['nullable','exists:prescriptions,id'],
            'prescribed_by'    => ['nullable','string','max:255'],
            'price_group'      => ['nullable','string','max:50'],
            'counter'          => ['nullable','string','max:50'],
            'job_status'       => ['required','in:received,processing,lens_ordered,frame_ordered,ready,delivered,cancelled'],
            'order_type'       => ['required','in:sales_order,pos_sale,pos_delivery'],
            'invoice_discount' => ['nullable','numeric','min:0'],
            'invoice_discount_percent'=>['nullable','numeric','min:0'],
            'tax_percent'      => ['nullable','numeric','min:0'],
            'other_tax_percent'=> ['nullable','numeric','min:0'],
            'by_cash'          => ['nullable','numeric','min:0'],
            'by_card'          => ['nullable','numeric','min:0'],
            'by_bank'          => ['nullable','numeric','min:0'],
            'by_insurance'     => ['nullable','numeric','min:0'],
            'by_gift'          => ['nullable','numeric','min:0'],
            'insurance_company'=> ['nullable','string','max:100'],
            'card_type'        => ['nullable','string','max:50'],
            'card_ref_number'  => ['nullable','string','max:100'],
            'remarks'          => ['nullable','string'],
            'prescription_remark'=>['nullable','string'],
            'od_sphere'        => ['nullable','string','max:20'],
            'od_cylinder'      => ['nullable','string','max:20'],
            'od_axis'          => ['nullable','string','max:20'],
            'od_add'           => ['nullable','string','max:20'],
            'os_sphere'        => ['nullable','string','max:20'],
            'os_cylinder'      => ['nullable','string','max:20'],
            'os_axis'          => ['nullable','string','max:20'],
            'os_add'           => ['nullable','string','max:20'],
            'od_ipd'           => ['nullable','string','max:20'],
            'os_ipd'           => ['nullable','string','max:20'],
            'pd'               => ['nullable','string','max:20'],
            'original_sale_id' => ['nullable','exists:sales,id'],
            'items'            => ['required','array','min:1'],
            'items.*.product_id'    => ['required','exists:products,id'],
            'items.*.quantity'      => ['required','integer','min:1'],
            'items.*.unit_price'    => ['required','numeric','min:0'],
            'items.*.discount_amount'=>['nullable','numeric','min:0'],
        ]);

        $isPOS      = $validated['order_type'] === 'pos_sale';
        $isDelivery = $validated['order_type'] === 'pos_delivery';

        // Build invoice number
        $lastId    = Sale::max('id') ?? 0;
        $branchCode= Branch::find($validated['branch_id'])?->name ?? 'Q';
        $invoiceNo = strtoupper(substr($branchCode,0,2)).'-'.str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);

        // Calculate totals
        $grossAmount=$itemDiscAmt=$subtotal=$totalQty=0;
        $items=[];
        foreach ($validated['items'] as $row) {
            $qty   = (int)$row['quantity'];
            $price = (float)$row['unit_price'];
            $disc  = (float)($row['discount_amount']??0);
            $lg    = $qty * $price;
            $ln    = max(0, $lg - $disc);
            $totalQty  += $qty;
            $grossAmount+= $lg;
            $itemDiscAmt+= $disc;
            $subtotal   += $ln;
            $product = Product::find($row['product_id']);
            $items[] = ['product_id'=>$row['product_id'],'item_type'=>$product?->type,'quantity'=>$qty,'unit_price'=>$price,'discount_amount'=>$disc,'line_total'=>$ln];
        }

        $invDisc    = (float)($validated['invoice_discount']??0);
        $invDiscPct = (float)($validated['invoice_discount_percent']??0);
        if (!$invDisc && $invDiscPct) $invDisc = round($subtotal * $invDiscPct/100, 2);

        $taxPct     = (float)($validated['tax_percent']??0);
        $otherTaxPct= (float)($validated['other_tax_percent']??0);
        $taxable    = max(0, $subtotal - $invDisc);
        $taxAmt     = round($taxable * $taxPct/100, 2);
        $otherTaxAmt= round($taxable * $otherTaxPct/100, 2);
        $grandTotal = max(0, $taxable + $taxAmt + $otherTaxAmt);

        $byCash = (float)($validated['by_cash']??0);
        $byCard = (float)($validated['by_card']??0);
        $byBank = (float)($validated['by_bank']??0);
        $byIns  = (float)($validated['by_insurance']??0);
        $byGift = (float)($validated['by_gift']??0);
        $amtPaid= round($byCash+$byCard+$byBank+$byIns+$byGift, 2);
        $balance= max(0, $grandTotal - $amtPaid);

        $payStatus = $amtPaid <= 0 ? 'unpaid' : ($balance <= 0 ? 'paid' : 'partial');

        // POS enforcement
        if ($isPOS || $isDelivery) {
            $effectiveBalance = $balance;
            if ($isDelivery && !empty($validated['original_sale_id'])) {
                $origSale = Sale::find($validated['original_sale_id']);
                if ($origSale) {
                    $effectiveBalance = max(0, (float)$origSale->balance_amount - $amtPaid);
                }
            }
            if ($effectiveBalance > 0.01) {
                if ($request->expectsJson()) return response()->json(['success'=>false,'message'=>'Full payment required for POS.'], 422);
                return back()->withErrors(['amount_paid'=>'Full payment is required for POS/delivery.'])->withInput();
            }
        }

        $saleId = null;
        DB::transaction(function() use (
            $invoiceNo,$validated,$isPOS,$isDelivery,$grandTotal,$subtotal,
            $grossAmount,$itemDiscAmt,$invDisc,$invDiscPct,$taxPct,$taxAmt,
            $otherTaxPct,$otherTaxAmt,$amtPaid,$balance,$payStatus,
            $totalQty,$byCash,$byCard,$byBank,$byIns,$byGift,$items,$request, &$saleId
        ) {
            // Handle Prescription saving
            $prescriptionId = $validated['prescription_id'] ?? null;
            if (empty($prescriptionId)) $prescriptionId = null;

            if (!empty($validated['customer_id'])) {
                $rxFields = ['od_sphere','od_cylinder','od_axis','od_add','os_sphere','os_cylinder','os_axis','os_add','pd','od_ipd','os_ipd'];
                $hasRxData = false;
                foreach ($rxFields as $f) { if (!empty($validated[$f])) { $hasRxData = true; break; } }

                $rxData = [
                    'customer_id'   => $validated['customer_id'],
                    'branch_id'     => $validated['branch_id'],
                    'prescribed_at' => $validated['invoice_date'],
                    'doctor_name'   => $validated['prescribed_by'] ?? null,
                    'pd'            => !empty($validated['pd']) ? $validated['pd'] : ($validated['od_ipd'] ?? $validated['os_ipd'] ?? null),
                    'od_sphere'     => $validated['od_sphere'] ?? null,
                    'od_cylinder'   => $validated['od_cylinder'] ?? null,
                    'od_axis'       => $validated['od_axis'] ?? null,
                    'od_add'        => $validated['od_add'] ?? null,
                    'os_sphere'     => $validated['os_sphere'] ?? null,
                    'os_cylinder'   => $validated['os_cylinder'] ?? null,
                    'os_axis'       => $validated['os_axis'] ?? null,
                    'os_add'        => $validated['os_add'] ?? null,
                    'remarks'       => $validated['prescription_remark'] ?? null,
                ];

                // When an existing customer prescription was selected, save any edits
                // made in this order back to that prescription record.
                if ($prescriptionId) {
                    $rx = Prescription::where('id', $prescriptionId)
                        ->where('customer_id', $validated['customer_id'])
                        ->first();

                    if ($rx) {
                        $rx->update($rxData);
                    } else {
                        $prescriptionId = null;
                    }
                }

                if (!$prescriptionId && $hasRxData) {
                    $rx = Prescription::create($rxData);
                    $prescriptionId = $rx->id;
                }
            }

            if (!empty($validated['original_sale_id'])) {
                $sale = Sale::find($validated['original_sale_id']);
                // Update existing sale
                $sale->update([
                    'job_status'      => 'delivered',
                    'payment_status'  => $payStatus,
                    'prescription_id' => $prescriptionId ?? $sale->prescription_id,
                    'by_cash'         => $sale->by_cash + $byCash,
                    'by_card'         => $sale->by_card + $byCard,
                    'by_bank'         => $sale->by_bank + $byBank,
                    'by_insurance'    => $sale->by_insurance + $byIns,
                    'by_gift'         => $sale->by_gift + $byGift,
                    'amount_paid'     => $sale->amount_paid + $amtPaid,
                    'balance_amount'  => max(0, $sale->balance_amount - $amtPaid),
                ]);
                $saleId = $sale->id;

                // If it was a sales_order, move stock from reserved to delivered
                if ($sale->order_type === 'sales_order') {
                    foreach ($sale->items as $it) {
                        $st = BranchProductStock::where('branch_id',$sale->branch_id)->where('product_id',$it->product_id)->first();
                        if ($st) $st->decrement('reserved_quantity', $it->quantity);
                    }
                }
                return;
            }

            $sale = Sale::create([
                'invoice_no'             => $invoiceNo,
                'invoice_date'           => $validated['invoice_date'],
                'delivery_date'          => $validated['delivery_date']??null,
                'branch_id'              => $validated['branch_id'],
                'customer_id'            => $validated['customer_id']??null,
                'employee_id'            => $validated['employee_id']??null,
                'optometrist_id'         => $validated['optometrist_id']??null,
                'technician_id'          => $validated['technician_id']??null,
                'prescription_id'        => $prescriptionId,
                'prescribed_by'          => $validated['prescribed_by']??null,
                'price_group'            => $validated['price_group']??'Default',
                'counter'                => $validated['counter']??null,
                'status'                 => 'confirmed',
                'order_type'             => $validated['order_type'],
                'job_status'             => $validated['job_status'],
                'payment_status'         => $payStatus,
                'insurance_company'      => $validated['insurance_company']??null,
                'by_cash'                => $byCash,
                'by_card'                => $byCard,
                'by_bank'                => $byBank,
                'by_insurance'           => $byIns,
                'by_gift'                => $byGift,
                'subtotal'               => $subtotal,
                'gross_amount'           => $grossAmount,
                'discount_amount'        => $invDisc,
                'item_discount_amount'   => $itemDiscAmt,
                'invoice_discount_percent'=> $invDiscPct,
                'tax_percent'            => $taxPct,
                'tax_amount'             => $taxAmt,
                'other_tax_percent'      => $otherTaxPct,
                'other_tax_amount'       => $otherTaxAmt,
                'grand_total'            => $grandTotal,
                'amount_paid'            => $amtPaid,
                'balance_amount'         => $balance,
                'total_quantity'         => $totalQty,
                'remarks'                => $validated['remarks']??null,
                'card_type'              => $validated['card_type']??null,
                'card_ref_number'        => $validated['card_ref_number']??null,
                'prescription_remark'    => $validated['prescription_remark']??null,
            ]);
            $saleId = $sale->id;

            foreach ($items as $item) {
                $item['sale_id'] = $sale->id;
                SaleItem::create($item);

                $stock = BranchProductStock::firstOrCreate(
                    ['branch_id'=>$sale->branch_id,'product_id'=>$item['product_id']],
                    ['quantity'=>0,'reserved_quantity'=>0,'reorder_level'=>0]
                );

                if ($isPOS || $isDelivery) {
                    // Direct POS: deduct from actual stock
                    $stock->decrement('quantity', $item['quantity']);
                } else {
                    // Sales Order: move to reserved
                    $stock->decrement('quantity', $item['quantity']);
                    $stock->increment('reserved_quantity', $item['quantity']);
                }
            }
        });

        $sale = Sale::find($saleId);
        app(\App\Services\AccountingIntegrationService::class)->postSale($sale->fresh());
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'invoice_no' => $sale->invoice_no,
                'sale_id' => $sale->id,
                'print_url' => route('sales.orders.print', $sale->id),
                'whatsapp_url' => $this->buildWhatsAppUrl($sale),
            ]);
        }
        return redirect()->route('sales.orders.show', $sale)->with('success','Order '.$invoiceNo.' saved.');
    }

    public function customerHistory(Request $request)
    {
        $customerId = $request->get('customer_id');
        if (!$customerId) return '';

        $sales = Sale::where('customer_id', $customerId)
            ->with('branch')
            ->orderBy('invoice_date', 'desc')
            ->get();

        return view('sales.partials.customer-history', compact('sales'));
    }

    public function customerPrescriptions(Request $request)
    {
        $customerId = $request->get('customer_id');
        if (!$customerId) return '';

        $prescriptions = Prescription::where('customer_id', $customerId)
            ->orderBy('prescribed_at', 'desc')
            ->get();

        return view('sales.partials.customer-prescriptions', compact('prescriptions'));
    }

    // ── Show ─────────────────────────────────────────────────────
    public function showOrder(Sale $sale): View
    {
        $sale->load(['branch','customer','employee','optometrist','technician','prescription','items.product']);
        return view('sales.show-order', compact('sale'));
    }

    // ── Cancel ───────────────────────────────────────────────────
    public function cancel(Sale $sale)
    {
        if ($sale->status === 'cancelled') {
            return back()->with('success','Already cancelled.');
        }
        foreach ($sale->items as $item) {
            $stock = BranchProductStock::where('branch_id',$sale->branch_id)->where('product_id',$item->product_id)->first();
            if ($stock) {
                $stock->increment('quantity', $item->quantity);
                if ($sale->order_type === 'sales_order') {
                    $stock->decrement('reserved_quantity', min($item->quantity, $stock->reserved_quantity));
                }
            }
        }
        $sale->update(['status'=>'cancelled','job_status'=>'cancelled']);
        return redirect()->route('sales.orders.show', $sale)->with('success','Order cancelled and stock restored.');
    }

    public function destroy(Sale $sale)
    {
        // Restore stock before deleting
        if ($sale->status !== 'cancelled') {
            foreach ($sale->items as $item) {
                $stock = BranchProductStock::where('branch_id', $sale->branch_id)
                    ->where('product_id', $item->product_id)->first();
                if ($stock) {
                    $stock->increment('quantity', $item->quantity);
                    if ($sale->order_type === 'sales_order') {
                        $stock->decrement('reserved_quantity', min($item->quantity, $stock->reserved_quantity));
                    }
                }
            }
        }
        $sale->items()->delete();
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Invoice deleted successfully.');
    }

    // ── Print ────────────────────────────────────────────────────
    public function printOrder(Sale $sale): View
    {
        $sale->load(['branch','customer','employee','optometrist','prescription','items.product']);
        return view('sales.print-order', compact('sale'));
    }

    public function sendWhatsApp(Sale $sale): RedirectResponse
    {
        $url = $this->buildWhatsAppUrl($sale);
        if (!$url) {
            return back()->with('error', 'Customer mobile number is missing or invalid for WhatsApp.');
        }

        return redirect()->away($url);
    }

    // ── Collection ───────────────────────────────────────────────
    public function collection(Sale $sale): View
    {
        $sale->load('customer','branch');
        return view('sales.collection', compact('sale'));
    }

    public function storeCollection(Request $request, Sale $sale)
    {
        $v = $request->validate([
            'amount_paid'          => ['required','numeric','min:0'],
            'payment_type'         => ['nullable','string','max:20'],
            'card_type'            => ['nullable','string','max:50'],
            'payment_reference'    => ['nullable','string','max:100'],
            'payment_approval_code'=> ['nullable','string','max:100'],
            'insurance_provider'   => ['nullable','string','max:100'],
        ]);
        $newPaid  = (float)$sale->amount_paid + (float)$v['amount_paid'];
        $balance  = max(0, (float)$sale->grand_total - $newPaid);
        $payStatus= $newPaid<=0?'unpaid':($balance<=0?'paid':'partial');
        $sale->update(['amount_paid'=>$newPaid,'balance_amount'=>$balance,'payment_status'=>$payStatus]);
        $collection = \App\Models\SaleCollection::create([
            'sale_id' => $sale->id,
            'branch_id' => $sale->branch_id,
            'collection_date' => now()->toDateString(),
            'amount' => $v['amount_paid'],
            'payment_type' => $v['payment_type'] ?? 'cash',
            'card_type' => $v['card_type'] ?? null,
            'reference_no' => $v['payment_reference'] ?? null,
            'approval_code' => $v['payment_approval_code'] ?? null,
            'created_by' => auth()->id(),
        ]);
        app(\App\Services\AccountingIntegrationService::class)->postCollection($collection);
        return redirect()->route('sales.orders.show',$sale)->with('success','Payment recorded. Balance: '.number_format($balance,2));
    }

    // ── POS ──────────────────────────────────────────────────────
    public function pos(): View
    {
        $branches     = Branch::where('is_active', true)->orderBy('name')->get();
        $customers    = Customer::where('is_active', true)->orderBy('name')->get();
        $salesPersons = Employee::salesPersons()->orderBy('name')->get();
        $products     = Product::where('is_active', true)->with(['category','brand','stocks'])->orderBy('name')->get();
        return view('sales.pos', compact('branches','customers','salesPersons','products'));
    }

    // ── Returns ──────────────────────────────────────────────────
    public function returns(): View
    {
        $sales = Sale::with(['branch','customer'])
            ->where('status','confirmed')
            ->latest('invoice_date')
            ->paginate(25);
        return view('sales.returns', compact('sales'));
    }

    public function createReturn(Request $request): View
    {
        $sale = null;
        $returnedQtyBySaleItem = [];
        if ($request->query('sale_id')) {
            $sale = Sale::with(['customer','branch','employee','items.product'])->find($request->query('sale_id'));
            if ($sale) {
                $returnedQtyBySaleItem = SaleReturnItem::query()
                    ->whereIn('sale_item_id', $sale->items->pluck('id')->all())
                    ->selectRaw('sale_item_id, SUM(quantity) as qty')
                    ->groupBy('sale_item_id')
                    ->pluck('qty', 'sale_item_id')
                    ->map(fn ($q) => (int)$q)
                    ->all();
            }
        }
        $branches = Branch::where('is_active',true)->orderBy('name')->get();
        return view('sales.create-return', compact('sale','branches','returnedQtyBySaleItem'));
    }

    public function storeReturn(Request $request)
    {
        $v = $request->validate([
            'sale_id'       => ['required','exists:sales,id'],
            'branch_id'     => ['required','exists:branches,id'],
            'return_date'   => ['required','date'],
            'return_type'   => ['required','in:full,partial'],
            'refund_method' => ['required','in:cash,card,credit_note,bank_transfer,store_credit,adjustment'],
            'workflow_action' => ['required', 'in:save_draft,process'],
            'reason'        => ['nullable','string'],
            'reason_code'   => ['nullable', 'in:damaged,expired,wrong_item,customer_return,other'],
            'remarks'       => ['nullable', 'string'],
            'items'         => ['required','array','min:1'],
            'items.*.sale_item_id' => ['required','exists:sale_items,id'],
            'items.*.product_id'   => ['required','exists:products,id'],
            'items.*.quantity'     => ['required','integer','min:0'],
        ]);

        $v['items'] = collect($v['items'])
            ->filter(fn ($row) => ((int)($row['quantity'] ?? 0)) > 0)
            ->values()
            ->all();
        if (count($v['items']) === 0) {
            return back()->withErrors(['items' => 'Please enter return quantity for at least one item.'])->withInput();
        }

        $origSale = Sale::with('items')->find($v['sale_id']);
        $lastId   = SaleReturn::max('id') ?? 0;
        $returnNo = 'RET-'.str_pad($lastId+1, 5, '0', STR_PAD_LEFT);
        $total    = 0;

        DB::transaction(function() use ($v, $origSale, $returnNo, &$total) {
            $workflowStatus = $v['workflow_action'] === 'save_draft' ? 'pending' : 'approved';
            $dbRefundMethod = match ($v['refund_method']) {
                'credit_note' => 'store_credit',
                'card', 'bank_transfer' => 'adjustment',
                default => $v['refund_method'],
            };
            $fullReason = trim(collect([
                $v['reason_code'] ?? null,
                $v['reason'] ?? null,
                $v['remarks'] ?? null,
            ])->filter()->implode(' | '));

            $ret = SaleReturn::create([
                'return_no'    => $returnNo,
                'sale_id'      => $v['sale_id'],
                'customer_id'  => $origSale->customer_id,
                'branch_id'    => $v['branch_id'],
                'employee_id'  => auth()->id(),
                'return_date'  => $v['return_date'],
                'return_type'  => $v['return_type'],
                'refund_method'=> $dbRefundMethod,
                'reason'       => $fullReason ?: null,
                'refund_amount'=> 0,
                'status'       => $workflowStatus,
            ]);

            foreach ($v['items'] as $item) {
                $saleItem = SaleItem::find($item['sale_item_id']);
                if (!$saleItem) continue;
                $alreadyReturned = (int) SaleReturnItem::where('sale_item_id', $saleItem->id)->sum('quantity');
                $balanceQty = max(0, (int)$saleItem->quantity - $alreadyReturned);
                if ($balanceQty <= 0) {
                    continue;
                }

                $qty   = min((int)$item['quantity'], $balanceQty);
                $price = (float)$saleItem->unit_price;
                $lt    = $qty * $price;
                $total+= $lt;

                SaleReturnItem::create([
                    'sale_return_id'=> $ret->id,
                    'sale_item_id'  => $item['sale_item_id'],
                    'product_id'    => $item['product_id'],
                    'quantity'      => $qty,
                    'unit_price'    => $price,
                    'line_total'    => $lt,
                ]);

                if ($workflowStatus === 'approved') {
                    // Return stock only when processed.
                    $stock = BranchProductStock::firstOrCreate(
                        ['branch_id'=>$v['branch_id'],'product_id'=>$item['product_id']],
                        ['quantity'=>0,'reserved_quantity'=>0,'reorder_level'=>0]
                    );
                    $stock->increment('quantity', $qty);
                }
            }

            $ret->update(['refund_amount'=>$total]);
        });

        $actionText = $v['workflow_action'] === 'save_draft' ? 'saved as draft' : 'processed';
        if ($v['workflow_action'] === 'process') {
            app(\App\Services\AccountingIntegrationService::class)->postSaleReturn(\App\Models\SaleReturn::where('return_no',$returnNo)->firstOrFail());
        }
        return redirect()->route('sales.returns')->with('success','Return '.$returnNo.' '.$actionText.'. Refund: QR '.number_format($total,2));
    }

    public function printReturn(SaleReturn $saleReturn): View
    {
        $saleReturn->load(['sale', 'customer', 'branch', 'items.product']);
        return view('sales.print-return', compact('saleReturn'));
    }

    public function history() {
        $sales = Sale::with(['branch','customer'])->latest('invoice_date')->paginate(25);
        return view('sales.history', compact('sales'));
    }

    public function delivery(): View {
        $sales = Sale::with(['branch','customer'])->whereIn('job_status',['received','processing','lens_ordered','frame_ordered','ready'])->latest('invoice_date')->paginate(25);
        return view('sales.delivery', compact('sales'));
    }

    public function cancellation(): View {
        $sales = Sale::with(['branch','customer'])->where('status','cancelled')->latest('invoice_date')->paginate(25);
        return view('sales.cancellation', compact('sales'));
    }

    // ── Load Pending Order for POS ───────────────────────────────
    public function loadPendingOrder(Sale $sale)
    {
        $sale->load(['customer','branch','items.product','prescription','optometrist']);
        return response()->json([
            'id'             => $sale->id,
            'invoice_no'     => $sale->invoice_no,
            'customer'       => $sale->customer,
            'grand_total'    => (float)$sale->grand_total,
            'amount_paid'    => (float)$sale->amount_paid,
            'balance_amount' => (float)$sale->balance_amount,
            'prescription'   => $sale->prescription,
            'items'          => $sale->items->map(fn($i)=>[
                'id'            => $i->id,
                'product_id'    => $i->product_id,
                'name'          => $i->product?->name,
                'sku'           => $i->product?->sku,
                'quantity'      => $i->quantity,
                'unit_price'    => (float)$i->unit_price,
                'discount_amount'=>(float)$i->discount_amount,
                'line_total'    => (float)$i->line_total,
            ]),
        ]);
    }

    private function buildWhatsAppUrl(Sale $sale): ?string
    {
        $sale->loadMissing(['customer', 'branch']);
        $rawPhone = (string) ($sale->customer?->phone ?? '');
        $digits = preg_replace('/\D+/', '', $rawPhone);
        if (!$digits) {
            return null;
        }

        // Normalize international prefixes (supports numbers entered as 00XXXXXXXX)
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        $customerName = $sale->customer?->name ?: 'Customer';
        $invoiceUrl = route('sales.orders.print', $sale, true);
        $message = "Dear {$customerName}, your invoice {$sale->invoice_no} amount QR "
            . number_format((float) $sale->grand_total, 2)
            . " is ready.\nView/Print: {$invoiceUrl}\nThank you.";

        return 'https://wa.me/' . $digits . '?text=' . urlencode($message);
    }
}
