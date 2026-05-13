<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CollectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'amount' => $this->amount,
            'notes' => $this->notes,
            'promotora' => new UserResource($this->whenLoaded('promotora')),
            'package' => new PackageResource($this->whenLoaded('package')),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
