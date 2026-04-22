<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['module_name'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_permissions')
            ->withPivot('can_add', 'can_edit', 'can_delete', 'can_print')
            ->withTimestamps();
    }
}
