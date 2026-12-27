<?php
namespace App\Services;

use App\Models\Customer;
use App\Models\FinancialYear;
use App\Models\PartyAccountingAudit;
use App\Models\PartyLedgerTransaction;
use App\Models\PartyPaymentAllocation;
use App\Models\Purchase;
use App\Models\PaymentVoucher;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Supplier;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PartyAccountingService
{
    public function syncCustomer(Customer $customer): void
    {
        $year=$this->year();
        $this->upsert('customer',$customer->id,$customer->branch_id,$customer->opening_balance,'opening',$customer->id,'customer','Opening balance');
        Sale::where('customer_id',$customer->id)->where('status','confirmed')->get()->each(function($sale)use($year){$this->upsert('customer',$sale->customer_id,$sale->branch_id,$sale->grand_total,'invoice',$sale->id,'sale',$sale->invoice_no,'debit','credit',$sale->invoice_date,$year->id);$this->syncSalePayment($sale,$year);});
        SaleReturn::where('customer_id',$customer->id)->where('status','approved')->get()->each(fn($return)=>$this->upsert('customer',$return->customer_id,$return->branch_id,$return->refund_amount,'refund',$return->id,'sale_return',$return->return_no,'credit','debit',$return->return_date,$year->id));
        $this->syncVouchers('customer',$customer->id,$year);
        $this->refreshCustomer($customer);
    }
    public function syncSupplier(Supplier $supplier): void
    {
        $year=$this->year();
        $this->upsert('supplier',$supplier->id,null,$supplier->opening_balance,'opening',$supplier->id,'supplier','Opening balance','credit','debit');
        Purchase::where('supplier_id',$supplier->id)->where('status','confirmed')->get()->each(fn($purchase)=>$this->upsert('supplier',$purchase->supplier_id,$purchase->branch_id,$purchase->grand_total,'invoice',$purchase->id,'purchase',$purchase->purchase_no,'credit','debit',$purchase->purchase_date,$year->id));
        PaymentVoucher::where('status','posted')->where('pay_to_supplier_id',$supplier->id)->get()->each(function($voucher){$this->upsert('supplier',$voucher->pay_to_supplier_id,$voucher->branch_id,0,'payment',$voucher->id,'payment_voucher',$voucher->doc_no,'debit','credit',$voucher->voucher_date,null,(float)$voucher->net_amount,0);$txn=PartyLedgerTransaction::where(['party_type'=>'supplier','source_type'=>'payment_voucher','source_id'=>$voucher->id,'transaction_type'=>'payment'])->first();if($txn)$this->autoAllocate($txn);});
        $this->syncVouchers('supplier',$supplier->id,$year);
        $this->refreshSupplier($supplier);
    }
    public function ledger(string $type,int $id,array $filters=[])
    {
        $query=PartyLedgerTransaction::with(['branch','allocations','allocatedTo'])->where('party_type',$type)->when($type==='customer',fn($q)=>$q->where('customer_id',$id),fn($q)=>$q->where('supplier_id',$id))->where('is_posted',true)->when($filters['branch_id']??null,fn($q,$v)=>$q->where('branch_id',$v))->when($filters['from']??null,fn($q,$v)=>$q->whereDate('transaction_date','>=',$v))->when($filters['to']??null,fn($q,$v)=>$q->whereDate('transaction_date','<=',$v))->orderBy('transaction_date')->orderBy('id')->get();
        $balance=0; return $query->map(function($row)use(&$balance,$type){$balance+=(float)$row->debit-(float)$row->credit;$row->running_balance=round($balance,2);$row->outstanding=$this->outstanding($row,$type);return $row;});
    }
    public function outstandingInvoices(string $type,int $id): array
    { return $this->ledger($type,$id)->filter(fn($row)=>in_array($row->transaction_type,['invoice','debit_note'])&&$row->outstanding>0.004)->values()->all(); }
    public function allocate(PartyLedgerTransaction $payment,array $items,int $userId): void
    {
        if(!$this->isPayment($payment))throw new RuntimeException('Only payment, receipt, refund or advance transactions can be allocated.');$available=$this->available($payment);$sum=0;
        foreach($items as $item){$invoice=PartyLedgerTransaction::findOrFail($item['invoice_transaction_id']);if($invoice->party_type!==$payment->party_type||($payment->party_type==='customer'?$invoice->customer_id!==$payment->customer_id:$invoice->supplier_id!==$payment->supplier_id))throw new RuntimeException('Invoice does not belong to this party.');$amount=round((float)$item['amount'],2);if($amount<=0||$amount>$this->outstanding($invoice,$payment->party_type)+0.004)throw new RuntimeException('Allocation exceeds invoice outstanding balance.');if(PartyPaymentAllocation::where('payment_transaction_id',$payment->id)->where('invoice_transaction_id',$invoice->id)->exists())throw new RuntimeException('This payment is already allocated to the selected invoice.');$sum+=$amount;}
        if($sum>$available+0.004)throw new RuntimeException('Allocation exceeds the available payment amount.');foreach($items as $item)PartyPaymentAllocation::create(['payment_transaction_id'=>$payment->id,'invoice_transaction_id'=>$item['invoice_transaction_id'],'amount'=>$item['amount'],'allocated_by'=>$userId]);PartyAccountingAudit::create(['party_transaction_id'=>$payment->id,'user_id'=>$userId,'action'=>'allocation','remarks'=>'Invoice allocation saved','ip_address'=>request()->ip()]);
    }
    public function recordVoucher(Voucher $voucher): void
    {
        if(!$voucher->customer_id&&!$voucher->supplier_id)return;$type=$voucher->customer_id?'customer':'supplier';$id=$voucher->customer_id?:$voucher->supplier_id;$debit=$credit=0;if($type==='customer'){$credit=in_array($voucher->voucher_type,['receipt','credit_note','payment'])?$voucher->total_credit?:$voucher->total_debit:0;$debit=in_array($voucher->voucher_type,['debit_note'])?$voucher->total_debit:0;}else{$debit=in_array($voucher->voucher_type,['payment','debit_note'])?$voucher->total_debit:0;$credit=in_array($voucher->voucher_type,['credit_note'])?$voucher->total_credit:0;}$this->upsert($type,$id,$voucher->branch_id,$debit,'voucher',$voucher->id,'voucher',$voucher->voucher_no,'debit','credit',$voucher->voucher_date,$voucher->financial_year_id,$debit,$credit);$txn=PartyLedgerTransaction::where(['party_type'=>$type,'source_type'=>'voucher','source_id'=>$voucher->id,'transaction_type'=>'voucher'])->first();if($txn&&$this->isPayment($txn))$this->autoAllocate($txn);
    }
    public function recordVoucherReversal(Voucher $voucher): void { $txn=PartyLedgerTransaction::where(['source_type'=>'voucher','source_id'=>$voucher->id,'transaction_type'=>'voucher'])->first();if(!$txn)return;$this->upsert($txn->party_type,$txn->customer_id?:$txn->supplier_id,$txn->branch_id,0,'voucher_reversal',$voucher->id,'voucher_reversal','Reversal '.$voucher->voucher_no,'debit','credit',$voucher->voucher_date,$voucher->financial_year_id,$txn->credit,$txn->debit); }
    private function syncSalePayment(Sale $sale,FinancialYear $year):void{if((float)$sale->amount_paid<=0)return;$this->upsert('customer',$sale->customer_id,$sale->branch_id,0,'payment',$sale->id,'sale_payment',$sale->invoice_no,'debit','credit',$sale->invoice_date,$year->id,0,(float)$sale->amount_paid);$txn=PartyLedgerTransaction::where(['party_type'=>'customer','source_type'=>'sale_payment','source_id'=>$sale->id,'transaction_type'=>'payment'])->first();if($txn)$this->autoAllocate($txn);}
    private function syncVouchers(string $type,int $id,FinancialYear $year):void{Voucher::where('status','posted')->where($type.'_id',$id)->get()->each(fn($v)=>$this->recordVoucher($v));}
    private function autoAllocate(PartyLedgerTransaction $payment):void{$available=$this->available($payment);if($available<=0)return;foreach($this->outstandingInvoices($payment->party_type,$payment->customer_id?:$payment->supplier_id) as $invoice){$amount=min($available,$invoice->outstanding);if($amount<=0)continue;if(!PartyPaymentAllocation::where('payment_transaction_id',$payment->id)->where('invoice_transaction_id',$invoice->id)->exists())PartyPaymentAllocation::create(['payment_transaction_id'=>$payment->id,'invoice_transaction_id'=>$invoice->id,'amount'=>$amount,'allocated_by'=>auth()->id()]);$available-=$amount;if($available<=0)break;}}
    public function available($payment):float{return max(0,($payment->party_type==='customer'?(float)$payment->credit:(float)$payment->debit)-(float)$payment->allocations()->sum('amount'));}
    private function outstanding($invoice,string $type):float{$allocated=(float)$invoice->allocatedTo()->sum('amount');return max(0,($type==='customer'?(float)$invoice->debit-(float)$invoice->credit:(float)$invoice->credit-(float)$invoice->debit)-$allocated);}
    private function isPayment($txn):bool{return in_array($txn->transaction_type,['payment','refund','voucher','opening'],true)&&($txn->party_type==='customer'?(float)$txn->credit>0:(float)$txn->debit>0);}
    private function upsert(string $party,int $id,?int $branch,float $amount,string $transactionType,int $sourceId,string $sourceType,string $reference,string $debitSide='debit',string $creditSide='credit', $date=null,?int $yearId=null,?float $explicitDebit=null,?float $explicitCredit=null):void{$debit=$explicitDebit??($debitSide==='debit'?$amount:0);$credit=$explicitCredit??($creditSide==='credit'?$amount:0);$data=['party_type'=>$party,$party==='customer'?'customer_id':'supplier_id'=>$id,'branch_id'=>$branch,'financial_year_id'=>$yearId?:$this->year()->id,'transaction_date'=>$date?:now()->toDateString(),'transaction_type'=>$transactionType,'reference_no'=>$reference,'source_type'=>$sourceType,'source_id'=>$sourceId,'debit'=>$debit,'credit'=>$credit,'description'=>$reference,'is_posted'=>true,'posted_by'=>auth()->id()];PartyLedgerTransaction::updateOrCreate(['party_type'=>$party,'source_type'=>$sourceType,'source_id'=>$sourceId,'transaction_type'=>$transactionType],$data);}
    private function refreshCustomer(Customer $customer):void{$balance=$this->ledger('customer',$customer->id)->sum(fn($r)=>(float)$r->debit-(float)$r->credit);$customer->updateQuietly(['current_balance'=>$balance]);}
    private function refreshSupplier(Supplier $supplier):void{$balance=$this->ledger('supplier',$supplier->id)->sum(fn($r)=>(float)$r->credit-(float)$r->debit);$supplier->updateQuietly(['current_balance'=>$balance]);}
    private function year():FinancialYear{return FinancialYear::where('is_closed',false)->orderByDesc('starts_on')->first()?:FinancialYear::firstOrCreate(['starts_on'=>now()->startOfYear()->toDateString(),'ends_on'=>now()->endOfYear()->toDateString()],['name'=>now()->year.' Financial Year']);}
}
