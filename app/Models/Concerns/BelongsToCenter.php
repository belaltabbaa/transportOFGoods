<?php

namespace App\Models\Concerns;

use App\Scopes\CenterScope;
use App\Support\CenterContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

trait BelongsToCenter
{
    public static function bootBelongsToCenter(): void
    {
        static::addGlobalScope(new CenterScope());

        static::saving(function (Model $model) {
            $ctxCenterId = CenterContext::id();

            // إذا عندنا سياق مركز (مستخدم عادي أو super_admin مع header) => نفرضه دائمًا
            if ($ctxCenterId !== null) {
                $model->setAttribute('center_id', $ctxCenterId);
                return;
            }

            // ctxCenterId = null (super_admin global)
            // لازم center_id يكون محدد (حتى ما ينحفظ null بالغلط)
            $current = $model->getAttribute('center_id');
            if ($current === null || $current === '') {
                throw ValidationException::withMessages([
                    'center_id' => ['Center context is required (send X-Center-Id or provide center_id).'],
                ]);
            }
        });
    }

    // حالات خاصة (لو بدك تعمل admin report أو job بدون scoping)
    public function scopeWithoutCenterScope($query)
    {
        return $query->withoutGlobalScope(CenterScope::class);
    }
}
