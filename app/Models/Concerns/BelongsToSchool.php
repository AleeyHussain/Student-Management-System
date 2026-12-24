<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

// Every query is limited to the logged-in user's school (super admin sees all)
trait BelongsToSchool
{
    protected static function bootBelongsToSchool(): void
    {
        static::addGlobalScope('school', function (Builder $query) {
            $user = auth()->user();
            if ($user && $user->role !== 'super_admin') {
                $query->where($query->getModel()->qualifyColumn('school_id'), $user->school_id);
            }
        });

        static::creating(function ($model) {
            $model->school_id ??= auth()->user()?->school_id;
        });
    }
}
