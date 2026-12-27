<?php
namespace App\Services;

use App\Models\Account;
use App\Models\AccountOpeningBalance;
use App\Models\FinancialYear;
use App\Models\JournalEntry;
use App\Models\PaymentVoucherJournal;
use Illuminate\Support\Collection;

class AccountLedgerService
{
    public function rows(Account $account, array $filters = []): Collection
    {
        $rows = collect();
        $branchId = $filters['branch_id'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        $openings = AccountOpeningBalance::query()->where('account_id', $account->id)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->when($filters['financial_year_id'] ?? null, fn($q,$id) => $q->where('financial_year_id',$id))->get();
        foreach ($openings as $opening) {
            $rows->push((object)['date'=>null,'document'=>'Opening Balance','description'=>'Opening balance','debit'=>(float)$opening->debit,'credit'=>(float)$opening->credit,'source'=>'opening']);
        }

        JournalEntry::with('lines')->where('status','posted')->whereHas('lines', fn($q) => $q->where('account_id',$account->id))
            ->when($branchId, fn($q) => $q->where('branch_id',$branchId))
            ->when($filters['financial_year_id'] ?? null, fn($q,$id) => $q->where('financial_year_id',$id))
            ->when($from, fn($q,$date) => $q->whereDate('entry_date','>=',$date))
            ->when($to, fn($q,$date) => $q->whereDate('entry_date','<=',$date))
            ->orderBy('entry_date')->orderBy('id')->get()->each(function($entry) use ($account,$rows) {
                foreach ($entry->lines->where('account_id',$account->id) as $line) $rows->push((object)['date'=>$entry->entry_date,'document'=>$entry->entry_no,'description'=>$line->description ?: $entry->narration,'debit'=>(float)$line->debit,'credit'=>(float)$line->credit,'source'=>'journal']);
            });

        PaymentVoucherJournal::with('voucher')->where('account_id',$account->id)->whereHas('voucher', function($q) use ($branchId,$from,$to) {
            $q->where('status','posted')->when($branchId, fn($q,$id)=>$q->where('branch_id',$id))->when($from, fn($q,$date)=>$q->whereDate('voucher_date','>=',$date))->when($to, fn($q,$date)=>$q->whereDate('voucher_date','<=',$date));
        })->orderBy('id')->get()->each(function($line) use ($rows) { $rows->push((object)['date'=>$line->voucher->voucher_date,'document'=>$line->voucher->doc_no,'description'=>$line->narration ?: $line->voucher->memo,'debit'=>(float)$line->debit,'credit'=>(float)$line->credit,'source'=>'payment_voucher']); });

        $balance = 0.0;
        return $rows->sortBy(fn($row) => $row->date?->format('Y-m-d').'|'.$row->document)->values()->map(function($row) use (&$balance) { $balance += $row->debit - $row->credit; $row->balance = round($balance,2); return $row; });
    }

    public function balance(Account $account, array $filters = []): float
    { return (float) optional($this->rows($account,$filters)->last())->balance; }
}
