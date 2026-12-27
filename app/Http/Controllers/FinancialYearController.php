<?php
namespace App\Http\Controllers;
use App\Models\FinancialYear;
use Illuminate\Http\Request;
class FinancialYearController extends Controller
{
    public function index(){return view('accounts.financial-years',['years'=>FinancialYear::orderByDesc('starts_on')->get()]);}
    public function store(Request $request){$data=$request->validate(['name'=>'required|string|max:100','starts_on'=>'required|date','ends_on'=>'required|date|after_or_equal:starts_on']);FinancialYear::create($data+['is_active'=>true,'is_closed'=>false]);return back()->with('success','Financial year created.');}
}
