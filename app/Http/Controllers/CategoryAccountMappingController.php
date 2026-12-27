<?php
namespace App\Http\Controllers;
use App\Models\Account;use App\Models\ProductCategory;use App\Models\ProductCategoryAccountMapping;use Illuminate\Http\Request;
class CategoryAccountMappingController extends Controller
{
 public function index(){return view('accounting.category-mappings',['categories'=>ProductCategory::orderBy('name')->get(),'accounts'=>Account::active()->orderBy('code')->get(),'mappings'=>ProductCategoryAccountMapping::get()->keyBy(fn($m)=>$m->product_category_id.':'.($m->branch_id??0))]);}
 public function store(Request $request){$data=$request->validate(['product_category_id'=>'required|exists:product_categories,id','inventory_account_id'=>'required|exists:accounts,id','revenue_account_id'=>'required|exists:accounts,id','cogs_account_id'=>'required|exists:accounts,id','sales_return_account_id'=>'nullable|exists:accounts,id','purchase_return_account_id'=>'nullable|exists:accounts,id']);ProductCategoryAccountMapping::updateOrCreate(['product_category_id'=>$data['product_category_id'],'branch_id'=>null],$data+['branch_id'=>null]);return back()->with('success','Category account mapping saved.');}
}
