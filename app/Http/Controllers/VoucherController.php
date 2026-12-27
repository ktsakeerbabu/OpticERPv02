<?php
namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\FinancialYear;
use App\Models\Supplier;
use App\Models\Voucher;
use App\Services\VoucherPostingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $vouchers=Voucher::with(['branch','customer','supplier'])->when($request->filled('type'),fn($q)=>$q->where('voucher_type',$request->type))->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))->when($request->filled('q'),fn($q)=>$q->where('voucher_no','like','%'.$request->q.'%'))->latest('voucher_date')->latest('id')->paginate(25)->withQueryString();
        return view('vouchers.index',compact('vouchers'));
    }
    public function create(Request $request)
    {
        $type=$request->get('type','payment'); abort_unless(array_key_exists($type,Voucher::TYPES),404); if(!FinancialYear::exists())FinancialYear::create(['name'=>now()->year.' Financial Year','starts_on'=>now()->startOfYear()->toDateString(),'ends_on'=>now()->endOfYear()->toDateString(),'is_active'=>true]);
        return view('vouchers.create',['voucher'=>null,'type'=>$type,'branches'=>Branch::where('is_active',true)->orderBy('name')->get(),'accounts'=>Account::active()->where('allow_posting',true)->orderBy('code')->get(),'customers'=>Customer::where('is_active',true)->orderBy('name')->get(),'suppliers'=>Supplier::where('is_active',true)->orderBy('name')->get(),'financialYears'=>FinancialYear::where('is_closed',false)->orderByDesc('starts_on')->get()]);
    }
    public function store(Request $request){return $this->save($request);}
    public function edit(Voucher $voucher){abort_if(in_array($voucher->status,['posted','reversed']),403,'Posted or reversed vouchers cannot be edited.');$voucher->load('lines');return view('vouchers.create',array_merge(['voucher'=>$voucher,'type'=>$voucher->voucher_type],$this->formData()));}
    public function update(Request $request,Voucher $voucher){abort_if(in_array($voucher->status,['posted','reversed']),403,'Posted or reversed vouchers cannot be edited.');return $this->save($request,$voucher);}
    public function show(Voucher $voucher){$voucher->load(['lines.account','branch','financialYear','customer','supplier','attachments','audits.user']);return view('vouchers.show',compact('voucher'));}
    public function print(Voucher $voucher){$voucher->load(['lines.account','branch','financialYear','customer','supplier']);return view('vouchers.print',compact('voucher'));}
    public function submit(Voucher $voucher){abort_unless($voucher->status==='draft'||$voucher->status==='rejected',422,'Only draft or rejected vouchers can be submitted.');$this->transition($voucher,'submitted','submit','Submitted for approval');return back()->with('success','Voucher submitted for approval.');}
    public function approve(Voucher $voucher){$this->authorizeVoucher('edit');abort_if($voucher->status!=='submitted',422,'Only submitted vouchers can be approved.');$this->transition($voucher,'approved','approve','Voucher approved');$voucher->update(['approved_by'=>auth()->id(),'approved_at'=>now()]);return back()->with('success','Voucher approved.');}
    public function reject(Request $request,Voucher $voucher){$this->authorizeVoucher('edit');abort_if($voucher->status!=='submitted',422,'Only submitted vouchers can be rejected.');$this->transition($voucher,'rejected','reject',$request->input('remarks','Voucher rejected'));$voucher->update(['rejected_by'=>auth()->id(),'rejected_at'=>now()]);return back()->with('success','Voucher rejected.');}
    public function post(Voucher $voucher){$this->authorizeVoucher('edit');abort_if($voucher->status!=='approved',422,'Only approved vouchers can be posted.');try{app(VoucherPostingService::class)->post($voucher,auth()->id());}catch(RuntimeException $e){return back()->with('error',$e->getMessage());}return back()->with('success','Voucher posted successfully.');}
    public function reverse(Voucher $voucher){$this->authorizeVoucher('edit');try{app(VoucherPostingService::class)->reverse($voucher,auth()->id());}catch(RuntimeException $e){return back()->with('error',$e->getMessage());}return back()->with('success','Reversal entry posted.');}
    private function save(Request $request,?Voucher $voucher=null)
    {
        $data=$request->validate(['voucher_type'=>'required|in:'.implode(',',array_keys(Voucher::TYPES)),'voucher_date'=>'required|date','branch_id'=>'required|exists:branches,id','financial_year_id'=>'required|exists:financial_years,id','reference_no'=>'nullable|string|max:100','customer_id'=>'nullable|exists:customers,id','supplier_id'=>'nullable|exists:suppliers,id','remarks'=>'nullable|string','lines'=>'required|array|min:2','lines.*.account_id'=>'required|exists:accounts,id','lines.*.debit'=>'nullable|numeric|min:0','lines.*.credit'=>'nullable|numeric|min:0','lines.*.description'=>'nullable|string|max:255','attachments'=>'nullable|array','attachments.*'=>'file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx']);
        if($voucher && $voucher->voucher_type!==$data['voucher_type'])return back()->withInput()->with('error','Voucher type cannot be changed.');
        $permission=$voucher?'edit':'add'; if(!auth()->user()->hasPermission('Voucher Management',$permission))abort(403);
        $accounts=Account::whereIn('id',collect($data['lines'])->pluck('account_id'))->get()->keyBy('id');$debit=collect($data['lines'])->sum(fn($line)=>(float)($line['debit']??0));$credit=collect($data['lines'])->sum(fn($line)=>(float)($line['credit']??0));
        foreach($data['lines'] as $line){$account=$accounts[$line['account_id']];if(!$account->is_active||!$account->allow_posting)return back()->withInput()->with('error','Posting is not allowed to account '.$account->code.'.');if((float)($line['debit']??0)>0&&(float)($line['credit']??0)>0)return back()->withInput()->with('error','A line cannot contain both debit and credit.');}
        if(round($debit,2)!==round($credit,2))return back()->withInput()->with('error','Debit and credit must be equal before saving a voucher.');
        DB::transaction(function()use($data,$debit,$credit,$voucher,$request){$was=$voucher?->status;if(!$voucher)$voucher=Voucher::create(['voucher_no'=>$this->number($data['voucher_type']),'voucher_type'=>$data['voucher_type'],'voucher_date'=>$data['voucher_date'],'branch_id'=>$data['branch_id'],'financial_year_id'=>$data['financial_year_id'],'reference_no'=>$data['reference_no']??null,'customer_id'=>$data['customer_id']??null,'supplier_id'=>$data['supplier_id']??null,'remarks'=>$data['remarks']??null,'status'=>'draft','total_debit'=>$debit,'total_credit'=>$credit,'created_by'=>auth()->id()]);else{$voucher->update(['voucher_date'=>$data['voucher_date'],'branch_id'=>$data['branch_id'],'financial_year_id'=>$data['financial_year_id'],'reference_no'=>$data['reference_no']??null,'customer_id'=>$data['customer_id']??null,'supplier_id'=>$data['supplier_id']??null,'remarks'=>$data['remarks']??null,'total_debit'=>$debit,'total_credit'=>$credit]);$voucher->lines()->delete();}foreach($data['lines'] as $line)$voucher->lines()->create(['account_id'=>$line['account_id'],'debit'=>$line['debit']??0,'credit'=>$line['credit']??0,'description'=>$line['description']??null]);if($request->hasFile('attachments'))foreach($request->file('attachments') as $file){$path=$file->store('vouchers','public');$voucher->attachments()->create(['uploaded_by'=>auth()->id(),'disk'=>'public','path'=>$path,'original_name'=>$file->getClientOriginalName(),'mime_type'=>$file->getMimeType(),'size'=>$file->getSize()]);}app(VoucherPostingService::class)->audit($voucher,'saved',$was,'draft','Voucher saved',auth()->id());});
        return redirect()->route('vouchers.show',$voucher??Voucher::latest('id')->first())->with('success','Voucher saved as draft.');
    }
    private function formData():array{return ['branches'=>Branch::where('is_active',true)->orderBy('name')->get(),'accounts'=>Account::active()->where('allow_posting',true)->orderBy('code')->get(),'customers'=>Customer::where('is_active',true)->orderBy('name')->get(),'suppliers'=>Supplier::where('is_active',true)->orderBy('name')->get(),'financialYears'=>FinancialYear::where('is_closed',false)->orderByDesc('starts_on')->get()];}
    private function number(string $type):string{$prefix=strtoupper(substr($type,0,3));$last=Voucher::where('voucher_type',$type)->latest('id')->value('voucher_no');$seq=$last?(int)substr($last,strrpos($last,'-')+1)+1:1;return $prefix.'-'.now()->format('Y').'-'.str_pad($seq,6,'0',STR_PAD_LEFT);}
    private function transition(Voucher $voucher,string $to,string $action,string $remarks):void{$this->authorizeVoucher('edit');$from=$voucher->status;$voucher->update(['status'=>$to]);app(VoucherPostingService::class)->audit($voucher,$action,$from,$to,$remarks,auth()->id());$voucher->approvals()->create(['user_id'=>auth()->id(),'action'=>$action,'comments'=>$remarks]);}
    private function authorizeVoucher(string $action):void{abort_unless(auth()->user()->hasPermission('Voucher Management',$action),403,'You do not have voucher approval permission.');}
}
