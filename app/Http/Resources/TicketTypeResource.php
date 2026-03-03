<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'char'       => $this->char,
            'code'       => $this->code,
            'value'      => $this->value,
            'desc'       => $this->desc,
            'min_weight' => $this->min_weight,
            'max_weight' => $this->max_weight,
            'is_private' => (bool) $this->is_private,
            'is_active'  => (bool) $this->is_active,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
