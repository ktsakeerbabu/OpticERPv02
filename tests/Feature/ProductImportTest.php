<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Branch;
use App\Models\BranchProductStock;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_can_be_imported_from_csv(): void
    {
        $user = User::factory()->create();
        ProductCategory::create(['name' => 'Frames', 'slug' => 'frames', 'type' => 'frame']);
        $branch = Branch::create(['name' => 'Main Branch', 'code' => 'MAIN', 'is_active' => true]);

        $csv = implode("\n", [
            'name,name_ar,sku,barcode,category,brand,supplier,type,model,color,size,quantity,min_stock_alert,purchase_price,selling_price,tax_percent,is_active',
            'Test Frame,,TF-001,123456,Frames,,,frame,Model 1,Black,54,12,2,100,200,5,1',
        ]);

        $response = $this->actingAs($user)->post(route('products.import-csv'), [
            'file' => UploadedFile::fake()->createWithContent('products.csv', $csv),
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'sku' => 'TF-001',
            'name' => 'Test Frame',
            'purchase_price' => 100,
            'selling_price' => 200,
        ]);
        $this->assertDatabaseHas('branch_product_stocks', [
            'branch_id' => $branch->id,
            'quantity' => 12,
        ]);
    }

    public function test_invalid_csv_does_not_partially_import_products(): void
    {
        $user = User::factory()->create();
        ProductCategory::create(['name' => 'Frames', 'slug' => 'frames', 'type' => 'frame']);

        $csv = implode("\n", [
            'name,sku,category,purchase_price,selling_price',
            'Valid Frame,TF-002,Frames,100,200',
            'Invalid Frame,TF-003,Missing Category,100,200',
        ]);

        $response = $this->actingAs($user)->post(route('products.import-csv'), [
            'file' => UploadedFile::fake()->createWithContent('products.csv', $csv),
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('products', ['sku' => 'TF-002']);
        $this->assertDatabaseMissing('products', ['sku' => 'TF-003']);
    }

    public function test_missing_identifiers_and_master_data_are_created_automatically(): void
    {
        $user = User::factory()->create();
        $branch = Branch::create(['name' => 'Main Branch', 'code' => 'MAIN', 'is_active' => true]);

        $csv = implode("\n", [
            'name,category,brand,supplier,qty,purchase_price,selling_price',
            'New Frame,Imported Frames,New Brand,New Supplier,4,50,100',
        ]);

        $response = $this->actingAs($user)->post(route('products.import-csv'), [
            'file' => UploadedFile::fake()->createWithContent('products.csv', $csv),
        ]);

        $response->assertRedirect(route('products.index'));
        $product = Product::where('name', 'New Frame')->firstOrFail();
        $this->assertNotEmpty($product->sku);
        $this->assertNotEmpty($product->barcode);
        $this->assertDatabaseHas('product_categories', ['name' => 'Imported Frames']);
        $this->assertDatabaseHas('brands', ['name' => 'New Brand']);
        $this->assertDatabaseHas('suppliers', ['name' => 'New Supplier']);
        $this->assertDatabaseHas('branch_product_stocks', [
            'branch_id' => $branch->id,
            'product_id' => $product->id,
            'quantity' => 4,
        ]);
        $this->assertInstanceOf(Brand::class, $product->brand);
        $this->assertInstanceOf(Supplier::class, $product->supplier);
    }

    public function test_common_csv_type_and_status_values_are_normalized(): void
    {
        $user = User::factory()->create();
        Branch::create(['name' => 'Main Branch', 'code' => 'MAIN', 'is_active' => true]);

        $csv = implode("\n", [
            'name,type,is_active,category,purchase_price,selling_price',
            'CSV Frame,Frames,Active,Frames,10,20',
            'CSV Lens,Lenses,Inactive,Lenses,10,20',
        ]);

        $response = $this->actingAs($user)->post(route('products.import-csv'), [
            'file' => UploadedFile::fake()->createWithContent('products.csv', $csv),
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['name' => 'CSV Frame', 'type' => 'frame', 'is_active' => 1]);
        $this->assertDatabaseHas('products', ['name' => 'CSV Lens', 'type' => 'lens', 'is_active' => 0]);
    }
}
