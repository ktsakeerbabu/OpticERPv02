<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\BranchProductStock;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockTransfer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_transfer_stock_out_and_receive_in(): void
    {
        $user = User::factory()->create();
        $branchA = Branch::create(['name' => 'Branch A', 'code' => 'BRA', 'is_active' => true]);
        $branchB = Branch::create(['name' => 'Branch B', 'code' => 'BRB', 'is_active' => true]);
        
        $category = ProductCategory::create(['name' => 'Frames', 'slug' => 'frames', 'type' => 'frame']);

        $product = Product::create([
            'sku' => 'TEST-SKU',
            'name' => 'Test Product',
            'product_category_id' => $category->id,
            'is_active' => true,
            'purchase_price' => 100,
            'selling_price' => 200,
        ]);

        // Initial stock at Branch A
        BranchProductStock::create([
            'branch_id' => $branchA->id,
            'product_id' => $product->id,
            'quantity' => 50,
        ]);

        $this->actingAs($user);

        // 1. Transfer OUT from Branch A to Branch B
        $response = $this->post(route('inventory.transfers.store_out'), [
            'date' => now()->format('Y-m-d'),
            'from_location_id' => $branchA->id,
            'to_location_id' => $branchB->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10]
            ],
            'notes' => 'Test transfer'
        ]);

        $response->assertRedirect(route('inventory.transfers.index'));
        
        // Check stock reduced at A
        $this->assertEquals(40, $product->getStockInBranch($branchA->id));
        
        $transfer = StockTransfer::first();
        $this->assertEquals('sent', $transfer->status);

        // 2. Receive IN at Branch B
        $response = $this->post(route('inventory.transfers.receive', $transfer));
        
        $response->assertRedirect(route('inventory.transfers.index'));
        
        $transfer->refresh();
        $this->assertEquals('received', $transfer->status);
        
        // Check stock increased at B
        $this->assertEquals(10, $product->getStockInBranch($branchB->id));
    }
}
