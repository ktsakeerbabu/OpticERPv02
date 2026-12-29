<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Branch;
use App\Models\FinancialYear;
use App\Models\JournalEntry;
use App\Services\FinancialReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialReportAccuracyTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_keep_accounts_separate_and_exclude_other_income_from_gross_profit(): void
    {
        $branch = Branch::create(['name'=>'Test','code'=>'TEST','is_active'=>true]);
        $year = FinancialYear::create(['name'=>'2026','starts_on'=>'2026-01-01','ends_on'=>'2026-12-31','is_active'=>true]);
        $entry = JournalEntry::create(['entry_no'=>'TEST-1','entry_date'=>'2026-06-01','branch_id'=>$branch->id,'financial_year_id'=>$year->id,'status'=>'posted']);
        foreach ([['100','Cash','asset',120,0],['400','Sales','income',0,100],['410','Other Income','other_income',0,20]] as [$code,$name,$type,$debit,$credit]) {
            $account = Account::create(['code'=>$code,'name'=>$name,'type'=>$type,'nature'=>$type==='asset'?'debit':'credit','currency'=>'QAR','is_active'=>true,'allow_posting'=>true]);
            $entry->lines()->create(['account_id'=>$account->id,'debit'=>$debit,'credit'=>$credit]);
        }
        $service = app(FinancialReportService::class);
        $trial = $service->build('trial-balance');
        $this->assertCount(3, $trial['rows']);
        $this->assertEquals(0, $trial['checks']['Trial Balance Difference']);
        $this->assertEquals(120, $service->build('profit-loss')['totals']['Net Profit']);
        $this->assertEquals(100, $service->build('gross-profit')['totals']['Gross Profit']);
    }
}
