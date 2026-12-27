<?php
namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Branch;
use App\Models\FinancialYear;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JournalEntryController extends Controller
{
    public function index(Request $request)
    {
        $entries=JournalEntry::with(['branch','financialYear'])->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))->latest('entry_date')->latest('id')->paginate(25)->withQueryString();
        return view('accounts.journal-entries',compact('entries'));
    }
    public function create()
    {
        if (!FinancialYear::exists()) FinancialYear::create(['name'=>now()->year.' Financial Year','starts_on'=>now()->startOfYear()->toDateString(),'ends_on'=>now()->endOfYear()->toDateString(),'is_active'=>true]);
        $branches=Branch::where('is_active',true)->orderBy('name')->get(); $accounts=Account::active()->where('allow_posting',true)->orderBy('code')->get(); $financialYears=FinancialYear::where('is_closed',false)->orderByDesc('starts_on')->get();
        return view('accounts.journal-create',compact('branches','accounts','financialYears'));
    }
    public function store(Request $request)
    {
        $data=$request->validate(['entry_date'=>'required|date','branch_id'=>'required|exists:branches,id','financial_year_id'=>'required|exists:financial_years,id','narration'=>'nullable|string','save_mode'=>'required|in:draft,posted','lines'=>'required|array|min:2','lines.*.account_id'=>'required|exists:accounts,id','lines.*.debit'=>'nullable|numeric|min:0','lines.*.credit'=>'nullable|numeric|min:0','lines.*.description'=>'nullable|string|max:255']);
        $accounts=Account::whereIn('id',collect($data['lines'])->pluck('account_id'))->get()->keyBy('id'); $debit=collect($data['lines'])->sum(fn($l)=>(float)($l['debit']??0)); $credit=collect($data['lines'])->sum(fn($l)=>(float)($l['credit']??0));
        foreach($data['lines'] as $line){ $account=$accounts[$line['account_id']]; if(!$account->allow_posting || !$account->is_active) return back()->withInput()->with('error','Posting is not allowed to '.$account->code.' - '.$account->name.'.'); if(((float)($line['debit']??0)>0)&&((float)($line['credit']??0)>0)) return back()->withInput()->with('error','A journal line cannot contain both debit and credit.'); }
        if($data['save_mode']==='posted' && round($debit,2)!==round($credit,2)) return back()->withInput()->with('error','A posted journal must balance. Debit: '.number_format($debit,2).' Credit: '.number_format($credit,2));
        DB::transaction(function() use($data){ $entry=JournalEntry::create(['entry_no'=>'JE-'.now()->format('YmdHis').'-'.random_int(10,99),'entry_date'=>$data['entry_date'],'branch_id'=>$data['branch_id'],'financial_year_id'=>$data['financial_year_id'],'status'=>$data['save_mode'],'narration'=>$data['narration']??null,'posted_at'=>$data['save_mode']==='posted'?now():null,'posted_by'=>$data['save_mode']==='posted'?auth()->id():null,'created_by'=>auth()->id()]); foreach($data['lines'] as $line)$entry->lines()->create(['account_id'=>$line['account_id'],'debit'=>$line['debit']??0,'credit'=>$line['credit']??0,'description'=>$line['description']??null]); });
        return redirect()->route('accounts.journal-entries')->with('success','Journal entry '.($data['save_mode']==='posted'?'posted':'saved as draft').'.');
    }
    public function show(JournalEntry $journalEntry){$journalEntry->load(['lines.account','branch','financialYear']);return view('accounts.journal-show',compact('journalEntry'));}
}
