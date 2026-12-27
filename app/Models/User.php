<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'allowed_discount',
        'location_type',
        'branch_id',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permissions')
            ->withPivot('can_view', 'can_add', 'can_edit', 'can_delete', 'can_print', 'can_approve', 'can_post')
            ->withTimestamps();
    }

    public function locations()
    {
        return $this->belongsToMany(Branch::class, 'user_locations', 'user_id', 'branch_id')->withTimestamps();
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission($module, $action = null)
    {
        if (($this->role ?? 'user') === 'admin') {
            return true;
        }

        $permission = $this->permissions()->where('module_name', $module)->first();
        if (!$permission) return false;

        if (!$action) return true;

        $pivotAction = 'can_' . $action;
        return (bool) $permission->pivot->$pivotAction;
    }

    public function canAccessBranch(?int $branchId): bool
    {
        if (!$branchId) {
            return true;
        }
        if (($this->role ?? 'user') === 'admin' || ($this->location_type ?? 'one') === 'all') {
            return true;
        }
        if (($this->location_type ?? 'one') === 'one') {
            return (int) $this->branch_id === (int) $branchId;
        }

        return $this->locations()->where('branches.id', $branchId)->exists();
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'allowed_discount' => 'decimal:2',
        ];
    }
}
