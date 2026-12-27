<?php
namespace App\Services;

use App\Models\JournalEntry;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class VoucherPostingService
{
    public function post(Voucher $voucher, ?int $userId=null): Voucher
    {
        if ($voucher->status!=='approved') throw new RuntimeException('Only approved vouchers can be posted.');
        $this->assertPeriodOpen($voucher);
        $this->assertBalanced($voucher);
        return DB::transaction(function() use($voucher,$userId){
            $entry=JournalEntry::create(['entry_no'=>'VE-'.$voucher->voucher_no,'entry_date'=>$voucher->voucher_date,'branch_id'=>$voucher->branch_id,'financial_year_id'=>$voucher->financial_year_id,'status'=>'posted','source_type'=>Voucher::class,'source_id'=>$voucher->id,'narration'=>$voucher->remarks,'posted_at'=>now(),'posted_by'=>$userId,'created_by'=>$voucher->created_by]);
            foreach($voucher->lines as $line)$entry->lines()->create(['account_id'=>$line->account_id,'debit'=>$line->debit,'credit'=>$line->credit,'description'=>$line->description ?: $voucher->voucher_no]);
            $from=$voucher->status; $voucher->update(['status'=>'posted','journal_entry_id'=>$entry->id,'posted_by'=>$userId,'posted_at'=>now()]); app(PartyAccountingService::class)->recordVoucher($voucher->fresh()); $this->audit($voucher,'posted',$from,'posted','Voucher posted',$userId); return $voucher->fresh();
        });
    }
    public function reverse(Voucher $voucher, ?int $userId=null): Voucher
    {
        if($voucher->status!=='posted') throw new RuntimeException('Only posted vouchers can be reversed.');
        $this->assertPeriodOpen($voucher);
        return DB::transaction(function() use($voucher,$userId){
            $entry=JournalEntry::create(['entry_no'=>'VR-'.$voucher->voucher_no,'entry_date'=>now()->toDateString(),'branch_id'=>$voucher->branch_id,'financial_year_id'=>$voucher->financial_year_id,'status'=>'posted','source_type'=>Voucher::class,'source_id'=>$voucher->id,'narration'=>'Reversal of '.$voucher->voucher_no.': '.$voucher->remarks,'posted_at'=>now(),'posted_by'=>$userId,'created_by'=>$voucher->created_by]);
            foreach($voucher->lines as $line)$entry->lines()->create(['account_id'=>$line->account_id,'debit'=>$line->credit,'credit'=>$line->debit,'description'=>'Reversal of '.$voucher->voucher_no]);
            $voucher->update(['status'=>'reversed','reversed_by'=>$userId,'reversed_at'=>now()]); app(PartyAccountingService::class)->recordVoucherReversal($voucher->fresh()); $this->audit($voucher,'reversed','posted','reversed','Reversal entry '.$entry->entry_no,$userId); return $voucher->fresh();
        });
    }
    public function assertBalanced(Voucher $voucher): void
    { if(round((float)$voucher->total_debit,2)!==round((float)$voucher->total_credit,2) || (float)$voucher->total_debit<=0) throw new RuntimeException('Voucher debit and credit totals must be equal and greater than zero.'); }
    public function assertPeriodOpen(Voucher $voucher): void
    { $year=$voucher->financialYear; if(!$year || $year->is_closed || $voucher->voucher_date->lt($year->starts_on) || $voucher->voucher_date->gt($year->ends_on)) throw new RuntimeException('The voucher date is outside the selected open financial period.'); }
    public function audit(Voucher $voucher,string $action,?string $from,?string $to,?string $remarks=null,?int $userId=null): void { $voucher->audits()->create(['user_id'=>$userId??auth()->id(),'action'=>$action,'from_status'=>$from,'to_status'=>$to,'remarks'=>$remarks,'ip_address'=>request()->ip()]); }
}
