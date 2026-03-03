<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'center_id'            => $this->center_id,
            'goods_id'             => $this->goods_id,
            'pattern'              => $this->pattern,
            'load_place'           => $this->load_place,
            'unload_place'         => $this->unload_place,
            'sender'               => $this->sender,
            'receiver'             => $this->receiver,
            'required_truck_count' => $this->required_truck_count,
            'state_id'             => $this->state_id,
            'required_truck_type'  => $this->required_truck_type,
            'created_by'           => $this->created_by,
            'created_at'           => $this->created_at?->toISOString(),
            'updated_at'           => $this->updated_at?->toISOString(),

            'goods_type_ref' => $this->whenLoaded('goodsType', fn () => [
                'id'   => $this->goodsType->id,
                'name' => $this->goodsType->name,
                'code' => $this->goodsType->code,
            ]),

            'sender_ref' => $this->whenLoaded('senderDest', fn () => [
                'id'   => $this->senderDest->id,
                'name' => $this->senderDest->name,
                'type' => $this->senderDest->type,
            ]),

            'receiver_ref' => $this->whenLoaded('receiverDest', fn () => [
                'id'   => $this->receiverDest->id,
                'name' => $this->receiverDest->name,
                'type' => $this->receiverDest->type,
            ]),

            'state_ref' => $this->whenLoaded('state', fn () => [
                'id'   => $this->state->id,
                'name' => $this->state->name,
            ]),

            'truck_type_ref' => $this->whenLoaded('requiredTruckType', fn () => [
                'id'   => $this->requiredTruckType->id,
                'name' => $this->requiredTruckType->name,
            ]),
        ];
    }
}
