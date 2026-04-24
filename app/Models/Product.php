<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'product_category_id', 'brand_id', 'supplier_id', 'sku', 'barcode', 'name', 'name_ar', 'type',
        'model', 'color', 'size', 'min_stock_alert',
        'purchase_price', 'selling_price', 'tax_percent', 'is_active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'tax_percent' => 'decimal:2',
        'min_stock_alert' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(BranchProductStock::class);
    }

    public function getStockInBranch(int $branchId): int
    {
        $s = $this->stocks()->where('branch_id', $branchId)->first();
        return $s ? (int) $s->quantity : 0;
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
