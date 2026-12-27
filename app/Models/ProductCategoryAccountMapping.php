<?php
namespace App\Models;use Illuminate\Database\Eloquent\Model;
class ProductCategoryAccountMapping extends Model{protected $fillable=['product_category_id','branch_id','inventory_account_id','revenue_account_id','cogs_account_id','sales_return_account_id','purchase_return_account_id'];public function category(){return $this->belongsTo(ProductCategory::class,'product_category_id');}}
