<?php

namespace App\Scopes;

use App\Support\CenterContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * @template TModel of \Illuminate\Database\Eloquent\Model
 * @implements \Illuminate\Database\Eloquent\Scope<TModel>
 */
final class CenterScope implements Scope
{
    /**
     * @param  Builder<TModel>  $builder
     * @param  TModel  $model
     */
    public function apply(Builder $builder, Model $model): void
    {
        $centerId = CenterContext::id();

        // null => super_admin global => لا فلترة
        if ($centerId === null) {
            return;
        }

        // الأفضل qualifyColumn لأنه يحل مشكلة alias/join
        $builder->where($model->qualifyColumn('center_id'), $centerId);
    }
}
