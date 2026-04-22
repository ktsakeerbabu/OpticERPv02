<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Account;
use App\Models\AccountTag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ChartOfAccountsTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_hierarchical_coa(): void
    {
        $assets = Account::create([
            'name' => 'Assets',
            'code' => '1000',
            'type' => 'asset',
        ]);

        $currentAssets = Account::create([
            'name' => 'Current Assets',
            'code' => '1100',
            'type' => 'asset',
            'parent_id' => $assets->id,
        ]);

        $cash = Account::create([
            'name' => 'Cash',
            'code' => '1110',
            'type' => 'asset',
            'parent_id' => $currentAssets->id,
        ]);

        $this->assertEquals($assets->id, $currentAssets->parent_id);
        $this->assertEquals($currentAssets->id, $cash->parent_id);
        $this->assertCount(1, $assets->children);
        $this->assertCount(1, $currentAssets->children);
        $this->assertEquals('Cash', $assets->children->first()->children->first()->name);
    }

    public function test_can_add_tags_to_account(): void
    {
        $account = Account::create([
            'name' => 'Marketing Expense',
            'code' => '5210',
            'type' => 'expense',
        ]);

        $account->tags()->create([
            'tag_type' => 'department',
            'value' => 'Sales',
        ]);

        $this->assertCount(1, $account->tags);
        $this->assertEquals('Sales', $account->tags->first()->value);
    }

    public function test_cannot_be_own_parent(): void
    {
        $this->expectException(\Exception::class);
        $account = Account::create([
            'name' => 'Marketing Expense',
            'code' => '5210',
            'type' => 'expense',
        ]);

        $account->parent_id = $account->id;
    }
}
