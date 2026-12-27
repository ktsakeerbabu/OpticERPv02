<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Account extends Model
{
    protected $fillable = [
        'name',
        'code',
        'type',
        'subtype',
        'account_group',
        'nature',
        'parent_id',
        'default_branch_id',
        'currency',
        'opening_debit',
        'opening_credit',
        'is_active',
        'allow_posting',
        'is_control',
        'is_system',
        'external_id',
        'sync_status',
        'cost_center',
        'profit_center',
        'budget_category',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_system' => 'boolean',
        'allow_posting' => 'boolean',
        'is_control' => 'boolean',
        'opening_debit' => 'decimal:2',
        'opening_credit' => 'decimal:2',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($account) {
            if (Auth::check()) {
                $account->created_by = Auth::id();
                $account->updated_by = Auth::id();
            }
        });

        static::updating(function ($account) {
            if (Auth::check()) {
                $account->updated_by = Auth::id();
            }
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    /**
     * Get all descendants (recursive children).
     */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    /**
     * Check if the account is a root account.
     */
    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Get the full hierarchy tree.
     */
    public static function getTree()
    {
        return static::whereNull('parent_id')
            ->with('descendants')
            ->orderBy('code')
            ->get();
    }

    /**
     * Prevent self-parenting and cycles.
     */
    public function setParentIdAttribute($value)
    {
        if ($value == $this->id && !is_null($value)) {
            throw new \Exception("An account cannot be its own parent.");
        }
        $this->attributes['parent_id'] = $value;
    }

    public function tags(): HasMany
    {
        return $this->hasMany(AccountTag::class);
    }

    public function openingBalances(): HasMany { return $this->hasMany(AccountOpeningBalance::class); }
    public function journalLines(): HasMany { return $this->hasMany(JournalEntryLine::class); }
    public function branches() { return $this->belongsToMany(Branch::class, 'account_branches')->withPivot('allow_posting')->withTimestamps(); }
    public function defaultBranch(): BelongsTo { return $this->belongsTo(Branch::class, 'default_branch_id'); }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope a query to only include active accounts.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get hierarchical code.
     */
    public function getFullCodeAttribute()
    {
        return $this->code . ' - ' . $this->name;
    }

    public function getDisplayTypeAttribute(): string
    {
        return match ($this->type) { 'revenue' => 'Income', 'cogs' => 'Cost of Goods Sold', 'other_income' => 'Other Income', 'other_expense' => 'Other Expenses', default => ucfirst($this->type) };
    }
}
