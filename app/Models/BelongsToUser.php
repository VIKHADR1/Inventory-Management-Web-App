<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToUser
{
    protected static function bootBelongsToUser(): void
    {
        static::addGlobalScope('owner', function (Builder $query) {
            $query->where($query->qualifyColumn('user_id'), auth()->id());
        });

        static::creating(function (Model $model) {
            $model->user_id = auth()->id();
        });
    }
}
