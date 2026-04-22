<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Brand;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\BranchProductStock;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class OpticalErpSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::firstOrCreate(
            ['code' => 'MAIN'],
            [
                'name' => 'Main Branch',
                'phone' => null,
                'email' => null,
                'address_line1' => '123 Optical Street',
                'city' => 'City',
                'country' => 'Country',
                'is_active' => true,
            ]
        );

        $categories = [
            ['name' => 'Frames', 'slug' => 'frames', 'type' => 'frame'],
            ['name' => 'Lenses', 'slug' => 'lenses', 'type' => 'lens'],
            ['name' => 'Contact Lenses', 'slug' => 'contact-lenses', 'type' => 'contact_lens'],
            ['name' => 'Reading Glasses', 'slug' => 'reading-glasses', 'type' => 'reading_glasses'],
            ['name' => 'Accessories', 'slug' => 'accessories', 'type' => 'accessory'],
        ];
        foreach ($categories as $c) {
            ProductCategory::firstOrCreate(['slug' => $c['slug']], $c);
        }

        $brands = [
            ['name' => 'Ray-Ban', 'code' => 'RAY'],
            ['name' => 'Titan Eye+', 'code' => 'TITAN'],
            ['name' => 'Generic', 'code' => 'GEN'],
        ];
        foreach ($brands as $b) {
            Brand::firstOrCreate(['code' => $b['code']], array_merge($b, ['is_active' => true]));
        }

        $frameCat = ProductCategory::where('slug', 'frames')->first();
        $lensCat = ProductCategory::where('slug', 'lenses')->first();
        $rayban = Brand::where('code', 'RAY')->first();
        $titan = Brand::where('code', 'TITAN')->first();

        $products = [
            ['name' => 'Classic Aviator Frame', 'sku' => 'FRM-001', 'type' => 'frame', 'category' => $frameCat, 'brand' => $rayban, 'selling_price' => 2999, 'purchase_price' => 1500],
            ['name' => 'Premium CR39 Lens', 'sku' => 'LNS-001', 'type' => 'lens', 'category' => $lensCat, 'brand' => $titan, 'selling_price' => 899, 'purchase_price' => 400],
            ['name' => 'Blue Cut Lens', 'sku' => 'LNS-002', 'type' => 'lens', 'category' => $lensCat, 'brand' => $titan, 'selling_price' => 1299, 'purchase_price' => 600],
            ['name' => 'Reading Glasses +2.0', 'sku' => 'RD-001', 'type' => 'reading_glasses', 'category' => ProductCategory::where('slug', 'reading-glasses')->first(), 'brand' => null, 'selling_price' => 499, 'purchase_price' => 200],
        ];
        foreach ($products as $p) {
            $product = Product::firstOrCreate(
                ['sku' => $p['sku']],
                [
                    'product_category_id' => $p['category']->id,
                    'brand_id' => $p['brand']?->id,
                    'name' => $p['name'],
                    'type' => $p['type'],
                    'selling_price' => $p['selling_price'],
                    'purchase_price' => $p['purchase_price'],
                    'min_stock_alert' => 5,
                    'is_active' => true,
                ]
            );
            BranchProductStock::firstOrCreate(
                ['branch_id' => $branch->id, 'product_id' => $product->id],
                ['quantity' => 50, 'reserved_quantity' => 0, 'reorder_level' => 5]
            );
        }

        Customer::firstOrCreate(
            ['code' => 'CUST-00001'],
            [
                'name' => 'Walk-in Customer',
                'phone' => null,
                'email' => null,
                'current_balance' => 0,
                'is_active' => true,
            ]
        );

        Supplier::firstOrCreate(
            ['code' => 'SUP-001'],
            [
                'name' => 'Main Lens Supplier',
                'contact_person' => 'John',
                'phone' => null,
                'current_balance' => 0,
                'is_active' => true,
            ]
        );
    }
}
