<?php
namespace App\Http\Controllers;
use App\Models\Account;use App\Models\Branch;use App\Models\Customer;use App\Models\FinancialYear;use App\Models\ProductCategory;use App\Models\Supplier;use App\Services\FinancialReportService;use Illuminate\Http\Request;
class FinancialReportController extends Controller
{
 public function index(Request $request,string $report){$service=app(FinancialReportService::class);$filters=$request->only(['from','to','branch_id','financial_year_id','account_id','party_id','category_id','customer_id','supplier_id']);$filters['party_id']=$filters['party_id']??$filters['customer_id']??$filters['supplier_id']??null;$data=$service->build($report,$filters);$options=$service->options();return view('financial-reports.report',compact('data','report','options','filters'));}
 public function export(Request $request,string $report){$filters=$request->only(['from','to','branch_id','financial_year_id','account_id','party_id']);$data=app(FinancialReportService::class)->build($report,$filters);$filename=str_replace('-','_',$report).'_'.now()->format('Ymd_His').'.csv';return response()->streamDownload(function()use($data){$out=fopen('php://output','w');fputcsv($out,$data['columns']);foreach($data['rows'] as $row)fputcsv($out,$row);foreach($data['totals']??[] as $key=>$value)fputcsv($out,[$key,$value]);fclose($out);},$filename,['Content-Type'=>'text/csv']);}
 public function print(Request $request,string $report){$filters=$request->only(['from','to','branch_id','financial_year_id','account_id','party_id']);$data=app(FinancialReportService::class)->build($report,$filters);return view('financial-reports.print',compact('data','filters'));}
}
