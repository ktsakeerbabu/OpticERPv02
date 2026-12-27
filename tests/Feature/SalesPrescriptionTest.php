<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\BranchProductStock;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Prescription;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesPrescriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_selected_customer_prescription_in_new_order_updates_it(): void
    {
        $user = User::factory()->create();
        $branch = Branch::create(['name' => 'Main Branch', 'code' => 'MAIN', 'is_active' => true]);
        $employee = Employee::create(['branch_id' => $branch->id, 'name' => 'Sales Staff', 'is_active' => true, 'is_sales_person' => true]);
        $customer = Customer::create(['branch_id' => $branch->id, 'code' => 'CUS-001', 'name' => 'Test Customer', 'is_active' => true]);
        $category = ProductCategory::create(['name' => 'Frames', 'slug' => 'frames', 'type' => 'frame']);
        $product = Product::create(['product_category_id' => $category->id, 'sku' => 'FRAME-001', 'name' => 'Test Frame', 'purchase_price' => 10, 'selling_price' => 20]);
        BranchProductStock::create(['branch_id' => $branch->id, 'product_id' => $product->id, 'quantity' => 10]);
        $prescription = Prescription::create([
            'customer_id' => $customer->id,
            'branch_id' => $branch->id,
            'prescribed_at' => '2026-12-03',
            'od_sphere' => '-1.00',
            'remarks' => 'Old remark',
        ]);

        $response = $this->actingAs($user)->post(route('sales.orders.store'), [
            'branch_id' => $branch->id,
            'customer_id' => $customer->id,
            'invoice_date' => '2026-12-03',
            'employee_id' => $employee->id,
            'prescription_id' => $prescription->id,
            'prescribed_by' => 'Dr. New',
            'job_status' => 'received',
            'order_type' => 'sales_order',
            'od_sphere' => '-2.00',
            'od_cylinder' => '-0.50',
            'od_axis' => '90',
            'os_sphere' => '-1.50',
            'pd' => '62',
            'prescription_remark' => 'Updated remark',
            'items' => [['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 20]],
        ]);

        $response->assertRedirect();
        $prescription->refresh();
        $this->assertSame('-2.00', $prescription->od_sphere);
        $this->assertSame('-0.50', $prescription->od_cylinder);
        $this->assertSame('90', $prescription->od_axis);
        $this->assertSame('Dr. New', $prescription->doctor_name);
        $this->assertSame('Updated remark', $prescription->remarks);
        $this->assertDatabaseHas('sales', ['prescription_id' => $prescription->id]);
    }
}
