<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PartyLedgerTransaction;
use App\Models\Supplier;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Voucher;
use App\Services\PartyAccountingService;
use Illuminate\Http\Request;
use RuntimeException;

class PartyAccountingController extends Controller
{
    public function customerLedger(Request $request, Customer $customer){return $this->ledger('customer',$customer,$request);}
    public function supplierLedger(Request $request, Supplier $supplier){return $this->ledger('supplier',$supplier,$request);}
    public function aging(Request $request,string $type){abort_unless(in_array($type,['customer','supplier'],true),404);$model=$type==='customer'?Customer::class:Supplier::class;$parties=$model::where('is_active',true)->orderBy('name')->get();$service=app(PartyAccountingService::class);$rows=$parties->map(function($party)use($service,$type){if($type==='customer')$service->syncCustomer($party);else$service->syncSupplier($party);$ledger=$service->ledger($type,$party->id);$open=$ledger->filter(fn($r)=>$r->outstanding>0.004&&in_array($r->transaction_type,['invoice','debit_note']));$buckets=['current'=>0,'1_30'=>0,'31_60'=>0,'61_90'=>0,'over_90'=>0];foreach($open as $invoice){$days=max(0,now()->startOfDay()->diffInDays($invoice->transaction_date));$bucket=$days===0?'current':($days<=30?'1_30':($days<=60?'31_60':($days<=90?'61_90':'over_90')));$buckets[$bucket]+=$invoice->outstanding;}return['party'=>$party,'total'=>array_sum($buckets),'buckets'=>$buckets];});return view('party.aging',compact('rows','type'));}
    public function allocate(Request $request,PartyLedgerTransaction $payment){$data=$request->validate(['allocations'=>'required|array|min:1','allocations.*.invoice_transaction_id'=>'required|exists:party_ledger_transactions,id','allocations.*.amount'=>'required|numeric|min:0.01']);try{app(PartyAccountingService::class)->allocate($payment,$data['allocations'],auth()->id());}catch(RuntimeException $e){return back()->with('error',$e->getMessage());}return back()->with('success','Payment allocation saved.');}
    public function transaction(PartyLedgerTransaction $transaction){$source=match($transaction->source_type){'sale'=>Sale::with('items.product')->find($transaction->source_id),'purchase'=>Purchase::with('items.product')->find($transaction->source_id),'voucher'=>Voucher::with('lines.account')->find($transaction->source_id),default=>null};return view('party.transaction',compact('transaction','source'));}
    public function export(Request $request,string $type,int $id){$service=app(PartyAccountingService::class);$party=$type==='customer'?Customer::findOrFail($id):Supplier::findOrFail($id);if($type==='customer')$service->syncCustomer($party);else$service->syncSupplier($party);$rows=$service->ledger($type,$id,$request->only('branch_id','from','to'));$filename=strtolower($party->code).'_ledger_'.now()->format('Ymd_His').'.csv';return response()->streamDownload(function()use($rows){$out=fopen('php://output','w');fputcsv($out,['Date','Type','Reference','Description','Debit','Credit','Balance','Outstanding']);foreach($rows as $row)fputcsv($out,[$row->transaction_date?->format('Y-m-d'),$row->transaction_type,$row->reference_no,$row->description,$row->debit,$row->credit,$row->running_balance,$row->outstanding]);fclose($out);},$filename,['Content-Type'=>'text/csv']);}
    private function ledger(string $type,$party,Request $request){$service=app(PartyAccountingService::class);if($type==='customer')$service->syncCustomer($party);else$service->syncSupplier($party);$rows=$service->ledger($type,$party->id,$request->only('branch_id','from','to'));$open=$service->outstandingInvoices($type,$party->id);$payments=$rows->filter(fn($r)=>$service->available($r)>0);return view('party.ledger',compact('type','party','rows','open','payments'));}
}
