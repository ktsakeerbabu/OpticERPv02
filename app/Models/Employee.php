<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'branch_id','name','username','password','role','email','phone','designation',
        'date_of_joining','salary','is_active','is_sales_person',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'date_of_joining' => 'date',
        'salary'          => 'decimal:2',
        'is_active'       => 'boolean',
        'is_sales_person' => 'boolean',
    ];

    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }

    public function user()
    {
        return $this->hasOne(User::class, 'username', 'username');
    }

    public function scopeOptometrists($q)    { return $q->where('designation','optometrist')->orWhere('role','optometrist'); }
    public function scopeSalesPersons($q)    { return $q->where('is_sales_person', true)->where('is_active', true); }
    public function scopeActive($q)          { return $q->where('is_active', true); }
}
