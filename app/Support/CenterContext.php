<?php

namespace App\Support;

use Illuminate\Http\Request;

final class CenterContext
{
    public static function id(): ?int
    {
        /** @var Request $request */
        $request = request();

        $v = $request->attributes->get('center_id');

        if ($v === null || $v === '') {
            return null;
        }

        return (int) $v;
    }

    public static function set(?int $centerId): void
    {
        request()->attributes->set('center_id', $centerId);
    }
}
