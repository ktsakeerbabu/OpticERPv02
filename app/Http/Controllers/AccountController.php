<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountOpeningBalance;
use App\Models\Branch;
use App\Models\FinancialYear;
use App\Services\AccountLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public const TYPES = ['asset','liability','equity','income','revenue','cogs','expense','other_income','other_expense'];

    public function index(Request $request)
    {
        $accounts = Account::with('parent')->withCount(['children','journalLines'])
            ->when($request->filled('q'), fn($q) => $q->where(fn($x) => $x->where('code','like','%'.$request->q.'%')->orWhere('name','like','%'.$request->q.'%')))
            ->when($request->filled('type'), fn($q) => $q->where('type',$request->type))
            ->when($request->filled('status'), fn($q) => $q->where('is_active',$request->status === 'active'))
            ->orderBy('code')->get();
        return view('accounts.index', ['accounts'=>$accounts,'types'=>self::typesForUi(),'filters'=>$request->only('q','type','status')]);
    }

    public function chart()
    {
        $rootAccounts = Account::whereNull('parent_id')->with('descendants')->orderBy('code')->get();
        return view('accounts.chart', compact('rootAccounts'));
    }

    public function create() { return view('accounts.create', $this->formData()); }

    public function store(Request $request)
    {
        $validated = $this->validateAccount($request);
        $year = $this->ensureYear($request->input('financial_year_id'));
        DB::transaction(function () use ($validated, $request, $year) {
            $account = Account::create($validated);
            $this->syncBranches($account, $request->input('branch_ids', []));
            $this->saveOpening($account, $request, $year);
        });
        return redirect()->route('accounts.index')->with('success', 'Account created successfully.');
    }

    public function show(Account $account, Request $request)
    {
        $account->load(['parent','children','tags','creator','updater','branches']);
        $ledger = app(AccountLedgerService::class)->rows($account, $request->only('branch_id','financial_year_id','from','to'));
        return view('accounts.show', array_merge(compact('account','ledger'), $this->filterData()));
    }

    public function ledger(Account $account, Request $request)
    {
        $ledger = app(AccountLedgerService::class)->rows($account, $request->only('branch_id','financial_year_id','from','to'));
        return view('accounts.ledger', array_merge(compact('account','ledger'), $this->filterData()));
    }

    public function edit(Account $account) { return view('accounts.edit', array_merge(['account'=>$account], $this->formData($account))); }

    public function update(Request $request, Account $account)
    {
        $validated = $this->validateAccount($request, $account);
        if ($account->id == ($validated['parent_id'] ?? null) || $this->isDescendant($account, $validated['parent_id'] ?? null)) return back()->withInput()->withErrors(['parent_id'=>'An account cannot be its own descendant.']);
        $year = $this->ensureYear($request->input('financial_year_id'));
        DB::transaction(function () use ($account,$validated,$request,$year) { $account->update($validated); $this->syncBranches($account,$request->input('branch_ids',[])); $this->saveOpening($account,$request,$year); });
        return redirect()->route('accounts.index')->with('success','Account updated successfully.');
    }

    public function toggle(Account $account) { $account->update(['is_active'=>!$account->is_active]); return back()->with('success','Account '.($account->is_active?'activated':'deactivated').'.'); }

    public function destroy(Account $account)
    {
        if ($account->is_system || $account->children()->exists() || $account->journalLines()->exists() || $account->openingBalances()->exists() || DB::table('payment_voucher_journals')->where('account_id',$account->id)->exists()) return back()->with('error','This account cannot be deleted because it is a system account, has children, opening balances, or posted transaction history. Deactivate it instead.');
        $account->delete();
        return redirect()->route('accounts.index')->with('success','Account deleted successfully.');
    }

    public function banks() { $bankAccounts = Account::active()->where(fn($q)=>$q->where('name','like','%bank%')->orWhere('name','like','%cash%')->orWhere('subtype','like','%bank%')->orWhere('subtype','like','%cash%'))->orderBy('code')->get(); return view('accounts.banks',compact('bankAccounts')); }

    private function validateAccount(Request $request, ?Account $account=null): array
    {
        $data = $request->validate(['name'=>'required|string|max:255','code'=>'required|string|max:50|unique:accounts,code,'.($account?->id ?? 'NULL'),'type'=>'required|in:'.implode(',',self::TYPES),'account_group'=>'required|string|max:100','nature'=>'required|in:debit,credit','subtype'=>'nullable|string|max:100','parent_id'=>'nullable|exists:accounts,id','default_branch_id'=>'nullable|exists:branches,id','currency'=>'required|string|max:10','opening_debit'=>'nullable|numeric|min:0','opening_credit'=>'nullable|numeric|min:0','is_active'=>'nullable|boolean','allow_posting'=>'nullable|boolean','is_control'=>'nullable|boolean']);
        $data['is_active']=(bool)($data['is_active']??false); $data['allow_posting']=(bool)($data['allow_posting']??false); $data['is_control']=(bool)($data['is_control']??false); return $data;
    }
    private function formData(?Account $account=null): array { $parents=Account::query()->when($account,fn($q)=>$q->where('id','!=',$account->id))->orderBy('code')->get(); return array_merge($this->filterData(), ['parents'=>$parents,'account'=>$account,'baseCurrency'=>\App\Models\Setting::get('currency.base_currency','QAR')]); }
    private function filterData(): array { return ['branches'=>Branch::where('is_active',true)->orderBy('name')->get(),'financialYears'=>FinancialYear::orderByDesc('starts_on')->get(),'types'=>self::typesForUi()]; }
    private static function typesForUi(): array { return ['asset'=>'Assets','liability'=>'Liabilities','equity'=>'Equity','income'=>'Income','cogs'=>'Cost of Goods Sold','expense'=>'Expenses','other_income'=>'Other Income','other_expense'=>'Other Expenses']; }
    private function ensureYear($id): FinancialYear { return $id ? FinancialYear::findOrFail($id) : FinancialYear::firstOrCreate(['starts_on'=>now()->startOfYear()->toDateString(),'ends_on'=>now()->endOfYear()->toDateString()],['name'=>now()->year.' Financial Year']); }
    private function syncBranches(Account $account, array $ids): void { $ids=array_values(array_filter(array_map('intval',$ids))); $account->branches()->sync(collect($ids)->mapWithKeys(fn($id)=>[$id=>['allow_posting'=>true]])->all()); }
    private function saveOpening(Account $account, Request $request, FinancialYear $year): void { $branches=$request->input('branch_ids',[]); foreach ($branches ?: [Branch::where('is_active',true)->value('id')] as $branchId) if($branchId) AccountOpeningBalance::updateOrCreate(['account_id'=>$account->id,'branch_id'=>$branchId,'financial_year_id'=>$year->id],['debit'=>$request->input('opening_debit',0),'credit'=>$request->input('opening_credit',0)]); }
    private function isDescendant(Account $account, $candidate): bool { while($candidate){ if((int)$candidate===$account->id)return true; $candidate=Account::whereKey($candidate)->value('parent_id'); } return false; }
}
