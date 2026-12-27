<?php
namespace Tests\Feature;

use App\Models\Account;
use App\Models\Branch;
use App\Models\FinancialYear;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\AccountingIntegrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountingIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_journal_reconciles_to_source_and_is_idempotent(): void
    {
        [$branch,$year,$category,$product] = $this->setupLedger();
        $sale = Sale::create(['invoice_no'=>'INV-TEST-1','invoice_date'=>'2026-12-05','branch_id'=>$branch->id,'status'=>'confirmed','grand_total'=>110,'amount_paid'=>100,'balance_amount'=>10,'by_cash'=>100,'tax_amount'=>10]);
        SaleItem::create(['sale_id'=>$sale->id,'product_id'=>$product->id,'quantity'=>1,'unit_price'=>100,'line_total'=>100,'tax_amount'=>0]);
        $service = app(AccountingIntegrationService::class);
        $service->postSale($sale);
        $service->postSale($sale);
        $this->assertDatabaseCount('accounting_source_journals',1);
        $entry = \App\Models\JournalEntry::first();
        $this->assertEquals($entry->lines()->sum('debit'),$entry->lines()->sum('credit'));
        $this->assertEquals(110,$entry->lines()->sum('debit'));
    }

    public function test_purchase_journal_matches_purchase_total_once(): void
    {
        [$branch,$year,$category,$product] = $this->setupLedger();
        $purchase = Purchase::create(['purchase_no'=>'PUR-TEST-1','purchase_date'=>'2026-12-05','branch_id'=>$branch->id,'supplier_id'=>\App\Models\Supplier::create(['code'=>'SUP-T','name'=>'Supplier'])->id,'status'=>'confirmed','subtotal'=>50,'grand_total'=>50,'net_amount'=>50]);
        PurchaseItem::create(['purchase_id'=>$purchase->id,'product_id'=>$product->id,'quantity'=>1,'rate'=>50,'amount'=>50,'line_total'=>50,'tax_amount'=>0]);
        $service = app(AccountingIntegrationService::class);
        $service->postPurchase($purchase);
        $service->postPurchase($purchase);
        $this->assertDatabaseCount('accounting_source_journals',1);
        $entry = \App\Models\JournalEntry::first();
        $this->assertEquals(50,$entry->lines()->sum('debit'));
        $this->assertEquals($entry->lines()->sum('debit'),$entry->lines()->sum('credit'));
    }

    private function setupLedger(): array
    {
        $branch=Branch::create(['name'=>'Test Branch','code'=>'TB-1','is_active'=>true]);
        FinancialYear::create(['name'=>'2026','starts_on'=>'2026-01-01','ends_on'=>'2026-12-31','is_active'=>true]);
        $category=ProductCategory::create(['name'=>'Frames','slug'=>'frames','type'=>'frame','is_active'=>true]);
        $product=Product::create(['product_category_id'=>$category->id,'sku'=>'SKU-T','name'=>'Test Frame','type'=>'frame','purchase_price'=>50,'selling_price'=>100,'is_active'=>true]);
        foreach([['1100','Cash','asset'],['1200','Customer Receivable','asset'],['1300','Inventory','asset'],['2100','Supplier Payable','liability'],['4000','Revenue','income'],['5000','COGS','cogs'],['2200','Tax','liability'],['5200','Charges','expense']] as [$code,$name,$type])Account::create(['code'=>$code,'name'=>$name,'type'=>$type,'account_group'=>'Test','nature'=>in_array($type,['liability','income'])?'credit':'debit','currency'=>'QAR','is_active'=>true,'allow_posting'=>true]);
        return [$branch,FinancialYear::first(),$category,$product];
    }
}
